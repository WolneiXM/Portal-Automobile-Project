@extends('components.Master.main')

@section('content')
<div class="lg:pl-64 p-6 space-y-4">
    <h1 class="text-2xl font-semibold">Upload inicial</h1>
    <p class="text-sm text-gray-600">Projeto #{{ $project->id }} - {{ $project->name }}</p>

    <form id="pattern-upload-form" class="space-y-3" enctype="multipart/form-data">
        @csrf
        <input type="file" name="image" accept="image/*" class="block border rounded p-2" required>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Enviar imagem</button>
    </form>

    <div id="upload-feedback" class="text-sm"></div>
    <a href="{{ route('pattern.editor', $project) }}" class="inline-block bg-gray-900 text-white px-4 py-2 rounded">Ir para editor de peças</a>
</div>

<script>
document.getElementById('pattern-upload-form').addEventListener('submit', async function (event) {
    event.preventDefault();
    const feedback = document.getElementById('upload-feedback');
    const formData = new FormData(this);

    const response = await fetch('{{ route('api.pattern.upload', $project) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    });

    const result = await response.json();
    feedback.textContent = result.message ?? 'Erro no upload.';
    feedback.className = response.ok ? 'text-green-600 text-sm' : 'text-red-600 text-sm';
});
</script>
@endsection
