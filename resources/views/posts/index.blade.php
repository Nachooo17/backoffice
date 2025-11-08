@extends('layout')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow-lg">
    <h1 class="text-2xl font-bold mb-4">Listado de Posts</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form method="GET" action="/posts" class="mb-4 flex gap-2">
        <input type="text" name="busqueda" value="{{ $busqueda }}" placeholder="Buscar..." class="border rounded-lg p-2 flex-grow">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Buscar</button>
        <a href="/posts/create" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Nuevo</a>
    </form>

    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Título</th>
                <th class="p-2 border">Autor</th>
                <th class="p-2 border">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
                <tr>
                    <td class="p-2 border">{{ $post->id }}</td>
                    <td class="p-2 border">{{ $post->title }}</td>
                    <td class="p-2 border">{{ $post->author }}</td>
                    <td class="p-2 border text-center">
                        <a href="/posts/{{ $post->id }}/edit" class="bg-yellow-500 text-white px-2 py-1 rounded">Editar</a>
                        <form method="POST" action="/posts/{{ $post->id }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Eliminar este post?')" class="bg-red-600 text-white px-2 py-1 rounded">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection
