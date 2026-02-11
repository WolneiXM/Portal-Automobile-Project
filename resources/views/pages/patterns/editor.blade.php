@extends('components.Master.main')

@section('content')
<div class="lg:pl-64 p-6">
    <h1 class="text-2xl font-semibold mb-4">Editor de peças</h1>
    <p class="text-sm text-gray-600 mb-4">Renomeie peças e ajuste flags manuais.</p>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div>
            <table class="w-full border" id="parts-table">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">Nome</th>
                        <th class="border p-2">Qtd</th>
                        <th class="border p-2">Dublar</th>
                        <th class="border p-2">Vazar</th>
                        <th class="border p-2">Riscar detalhe</th>
                        <th class="border p-2">Espelhar</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <button id="save-parts" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Salvar ajustes manuais</button>
            <div id="save-feedback" class="text-sm mt-2"></div>
        </div>

        <div class="border rounded p-4 bg-gray-50">
            <h2 class="font-semibold mb-2">Preview SVG/Imagem</h2>
            <img id="pattern-preview" src="" alt="Preview do molde" class="max-w-full rounded border hidden">
            <p id="preview-empty" class="text-sm text-gray-500">Envie uma imagem no passo inicial para visualizar aqui.</p>
        </div>
    </div>

    <a href="{{ route('pattern.settings', $project) }}" class="inline-block mt-6 bg-gray-900 text-white px-4 py-2 rounded">Próximo: configurações finais</a>
</div>

<script>
const apiUrl = '{{ route('api.pattern.parts.index', $project) }}';
const saveUrl = '{{ route('api.pattern.parts.adjustments', $project) }}';

function rowTemplate(part) {
    return `<tr data-id="${part.id ?? ''}">
        <td class="border p-2"><input class="w-full border rounded p-1" name="name" value="${part.name ?? ''}"></td>
        <td class="border p-2">
            <select name="quantity" class="border rounded p-1">
                <option value="2" ${part.quantity == 2 ? 'selected' : ''}>2x</option>
                <option value="4" ${part.quantity == 4 ? 'selected' : ''}>4x</option>
            </select>
        </td>
        <td class="border p-2 text-center"><input type="checkbox" name="double" ${part.double ? 'checked' : ''}></td>
        <td class="border p-2 text-center"><input type="checkbox" name="hollow" ${part.hollow ? 'checked' : ''}></td>
        <td class="border p-2 text-center"><input type="checkbox" name="scratch_detail" ${part.scratch_detail ? 'checked' : ''}></td>
        <td class="border p-2 text-center"><input type="checkbox" name="mirror" ${part.mirror ? 'checked' : ''}></td>
    </tr>`;
}

async function loadParts() {
    const response = await fetch(apiUrl, { headers: { 'Accept': 'application/json' } });
    const payload = await response.json();
    const tbody = document.querySelector('#parts-table tbody');
    tbody.innerHTML = '';
    (payload.parts || []).forEach((part) => tbody.insertAdjacentHTML('beforeend', rowTemplate(part)));

    if (payload.image_path) {
        document.getElementById('pattern-preview').src = '/storage/' + payload.image_path;
        document.getElementById('pattern-preview').classList.remove('hidden');
        document.getElementById('preview-empty').classList.add('hidden');
    }
}

function collectParts() {
    return Array.from(document.querySelectorAll('#parts-table tbody tr')).map((row) => ({
        id: row.dataset.id || null,
        name: row.querySelector('[name="name"]').value,
        quantity: Number(row.querySelector('[name="quantity"]').value),
        double: row.querySelector('[name="double"]').checked,
        hollow: row.querySelector('[name="hollow"]').checked,
        scratch_detail: row.querySelector('[name="scratch_detail"]').checked,
        mirror: row.querySelector('[name="mirror"]').checked,
    }));
}

document.getElementById('save-parts').addEventListener('click', async () => {
    const feedback = document.getElementById('save-feedback');
    const response = await fetch(saveUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ parts: collectParts() })
    });

    const result = await response.json();
    feedback.textContent = result.message ?? 'Erro ao salvar ajustes.';
    feedback.className = response.ok ? 'text-green-600 text-sm mt-2' : 'text-red-600 text-sm mt-2';
    if (response.ok) {
        loadParts();
    }
});

loadParts();
</script>
@endsection
