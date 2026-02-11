<?php

namespace App\Http\Controllers;

use App\Models\PatternPart;
use App\Models\PatternPartVersion;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatternPartApiController extends Controller
{
    public function upload(Request $request, Project $project): JsonResponse
    {
        $data = $request->validate([
            'image' => ['required', 'file', 'image', 'max:10240'],
        ]);

        $path = $data['image']->store("patterns/{$project->id}", 'public');

        $project->update([
            'pattern_image_path' => $path,
        ]);

        $detectedParts = $this->detectParts();

        DB::transaction(function () use ($project, $detectedParts, $request): void {
            $project->patternParts()->delete();

            foreach ($detectedParts as $part) {
                $project->patternParts()->create($part);
            }

            $this->createVersionSnapshot($project, $request->user()?->id);
        });

        return response()->json([
            'message' => 'Imagem enviada e peças detectadas com sucesso.',
            'image_path' => $path,
            'parts' => $project->patternParts()->get(),
        ]);
    }

    public function index(Project $project): JsonResponse
    {
        return response()->json([
            'project_id' => $project->id,
            'image_path' => $project->pattern_image_path,
            'parts' => $project->patternParts()->orderBy('id')->get(),
            'latest_version' => $project->patternPartVersions()->max('version_number') ?? 0,
        ]);
    }

    public function saveAdjustments(Request $request, Project $project): JsonResponse
    {
        $data = $request->validate([
            'parts' => ['required', 'array', 'min:1'],
            'parts.*.id' => ['nullable', 'integer', 'exists:pattern_parts,id'],
            'parts.*.name' => ['required', 'string', 'max:255'],
            'parts.*.quantity' => ['required', 'integer', 'in:2,4'],
            'parts.*.double' => ['required', 'boolean'],
            'parts.*.hollow' => ['required', 'boolean'],
            'parts.*.scratch_detail' => ['required', 'boolean'],
            'parts.*.mirror' => ['required', 'boolean'],
            'settings' => ['nullable', 'array'],
            'settings.height' => ['nullable', 'numeric', 'min:0'],
            'settings.margin' => ['nullable', 'numeric', 'min:0'],
            'settings.mode' => ['nullable', 'string', 'in:2D,3D'],
            'settings.mirror' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($project, $data, $request): void {
            foreach ($data['parts'] as $partData) {
                $part = isset($partData['id'])
                    ? PatternPart::query()->where('project_id', $project->id)->find($partData['id'])
                    : null;

                $version = ($part?->version ?? 0) + 1;

                if ($part) {
                    $part->update([
                        'name' => $partData['name'],
                        'quantity' => $partData['quantity'],
                        'double' => $partData['double'],
                        'hollow' => $partData['hollow'],
                        'scratch_detail' => $partData['scratch_detail'],
                        'mirror' => $partData['mirror'],
                        'version' => $version,
                    ]);
                    continue;
                }

                $project->patternParts()->create([
                    'name' => $partData['name'],
                    'quantity' => $partData['quantity'],
                    'double' => $partData['double'],
                    'hollow' => $partData['hollow'],
                    'scratch_detail' => $partData['scratch_detail'],
                    'mirror' => $partData['mirror'],
                    'version' => 1,
                ]);
            }

            if (isset($data['settings'])) {
                $project->update(['pattern_settings' => $data['settings']]);
            }

            $this->createVersionSnapshot($project, $request->user()?->id);
        });

        return response()->json([
            'message' => 'Ajustes salvos com sucesso.',
            'parts' => $project->patternParts()->orderBy('id')->get(),
            'latest_version' => $project->patternPartVersions()->max('version_number') ?? 1,
        ]);
    }

    private function createVersionSnapshot(Project $project, ?int $userId = null): void
    {
        $nextVersion = ($project->patternPartVersions()->max('version_number') ?? 0) + 1;

        PatternPartVersion::create([
            'project_id' => $project->id,
            'version_number' => $nextVersion,
            'user_id' => $userId,
            'payload' => [
                'parts' => $project->patternParts()->orderBy('id')->get()->toArray(),
                'settings' => $project->pattern_settings,
            ],
        ]);
    }

    private function detectParts(): array
    {
        return [
            ['name' => 'Frente', 'quantity' => 2, 'double' => false, 'hollow' => false, 'scratch_detail' => false, 'mirror' => false, 'version' => 1],
            ['name' => 'Costas', 'quantity' => 2, 'double' => false, 'hollow' => false, 'scratch_detail' => false, 'mirror' => false, 'version' => 1],
            ['name' => 'Manga', 'quantity' => 2, 'double' => false, 'hollow' => false, 'scratch_detail' => false, 'mirror' => false, 'version' => 1],
        ];
    }
}
