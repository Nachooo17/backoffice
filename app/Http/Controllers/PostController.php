<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->get('busqueda');
        $query = Post::query();

        if ($busqueda) {
            $query->where('title', 'like', "%$busqueda%")
                  ->orWhere('author', 'like', "%$busqueda%");
        }

        $posts = $query->latest()->paginate(10);
        return view('posts.index', compact('posts', 'busqueda'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'content' => 'required',
        ]);

        Post::create($request->all());
        return redirect('/posts')->with('success', 'Post creado correctamente.');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'content' => 'required',
        ]);

        $post = Post::findOrFail($id);
        $post->update($request->all());
        return redirect('/posts')->with('success', 'Post actualizado correctamente.');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect('/posts')->with('success', 'Post eliminado correctamente.');
    }
}
