@extends('layout')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow-lg">
    <h1 class="text-2xl font-bold mb-4">Nuevo Post</h1>

    <form method="POST" action="/posts">
        @csrf
        <div class="mb-4">
            <label class="block font-semibold mb-1">Título</label>
            <input type="text" name="title" class="w-full border rounded-lg p-2" required>
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-1">Autor</label>
            <input type="text" name="author" class="w-full border rounded-lg p-2" required>
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-1">Contenido</label>
            <textarea name="content" rows="6" class="w-full border rounded-lg p-2" required></textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Guardar</button>
            <a href="/posts" class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">Volver</a>
        </div>
    </form>
</div>
@endsection
