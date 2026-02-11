@extends('components.Master.main')

@section('content')
<div class="lg:pl-64 p-6 max-w-3xl space-y-4">
    <h1 class="text-2xl font-semibold">Configurações finais</h1>
    <p class="text-sm text-gray-600">Defina altura, margem e visualização.</p>

    <form id="pattern-settings-form" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm">Altura</label>
            <input type="number" name="height" min="0" step="0.1" class="w-full border rounded p-2" placeholder="Ex: 175">
        </div>
        <div>
            <label class="block text-sm">Margem</label>
            <input type="number" name="margin" min="0" step="0.1" class="w-full border rounded p-2" placeholder="Ex: 1.5">
        </div>
        <div>
            <label class="block text-sm">Modo</label>
            <select name="mode" class="w-full border rounded p-2">
                <option value="2D">2D</option>
                <option value="3D">3D</option>
            </select>
        </div>
        <div class="flex items-center gap-2 mt-6">
            <input type="checkbox" name="mirror" id="mirror-mode">
            <label for="mirror-mode">Espelhar visualização</label>
        </div>

        <div class="md:col-span-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Salvar configurações</button>
        </div>
    </form>

    <div id="settings-feedback" class="text-sm"></div>
</div>

<script>
const settingsUrl = '{{ route('api.pattern.parts.adjustments', $project) }}';
const partsUrl = '{{ route('api.pattern.parts.index', $project) }}';

async function currentParts() {
    const response = await fetch(partsUrl, { headers: { 'Accept': 'application/json' } });
    const payload = await response.json();
    return payload.parts || [];
}

document.getElementById('pattern-settings-form').addEventListener('submit', async function (event) {
    event.preventDefault();
    const feedback = document.getElementById('settings-feedback');
    const parts = await currentParts();
    const form = new FormData(this);

    const response = await fetch(settingsUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            parts,
            settings: {
                height: form.get('height') ? Number(form.get('height')) : null,
                margin: form.get('margin') ? Number(form.get('margin')) : null,
                mode: form.get('mode'),
                mirror: form.get('mirror') === 'on',
            }
        })
    });

    const result = await response.json();
    feedback.textContent = result.message ?? 'Não foi possível salvar configurações.';
    feedback.className = response.ok ? 'text-green-600 text-sm' : 'text-red-600 text-sm';
});
</script>
@endsection
