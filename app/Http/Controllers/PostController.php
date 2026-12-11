<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::with(['user', 'corrections'])
            ->when($request->lang, fn ($q, $lang) => $q->where('language', $lang))
            ->when($request->mine, fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'language' => 'required|in:en,es',
            'content' => 'required|string|min:10',
        ]);

        $post = $request->user()->posts()->create($validated);

        return redirect()->route('posts.show', $post)->with('success', '¡Texto publicado!');
    }

    public function show(Post $post)
    {
        $post->load(['user', 'corrections.user']);
        return view('posts.show', compact('post'));
    }
    public function destroy(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para eliminar este texto.');
        }

        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', 'El texto se ha eliminado correctamente.');
    }
}