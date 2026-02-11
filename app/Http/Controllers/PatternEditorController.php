<?php

namespace App\Http\Controllers;

use App\Models\Project;

class PatternEditorController extends Controller
{
    public function upload(Project $project)
    {
        return view('pages.patterns.upload', compact('project'));
    }

    public function editor(Project $project)
    {
        return view('pages.patterns.editor', compact('project'));
    }

    public function settings(Project $project)
    {
        return view('pages.patterns.settings', compact('project'));
    }
}
