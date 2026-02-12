<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PostController extends Controller
{
    // LISTAR (Dashboard)
    public function index()
    {
        return Inertia::render('Admin/Posts/Index', [
            'posts' => Post::where('user_id', Auth::id())
                ->orderByDesc('created_at')
                ->get()
        ]);
    }

    //TELA DE CRIAÇÃO
    public function create()
    {
        return Inertia::render('Admin/Posts/Create');
    }

    //  SALVAR NOVO
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_published' => 'boolean'
        ]);

        $post = new Post($validated);
        $post->user_id = Auth::id();
        $post->slug = Str::slug($validated['title']);

        if ($validated['is_published']) {
            $post->published_at = now();
        }

        $post->save();

        return redirect()->route('posts.index');
    }

    // TELA DE EDIÇÃO 
    public function edit(Post $post)
    {
        // Segurança: Garante que só o dono pode editar
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        return Inertia::render('Admin/Posts/Edit', [
            'post' => $post
        ]);
    }

    // ATUALIZAR 
    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_published' => 'boolean'
        ]);

        $post->fill($validated);

        // Atualiza o slug se o título mudar
        if ($post->isDirty('title')) {
            $post->slug = Str::slug($validated['title']);
        }

        // Define data de publicação se for publicado agora
        if ($validated['is_published'] && !$post->published_at) {
            $post->published_at = now();
        }

        $post->save();

        return redirect()->route('posts.index');
    }

    // DELETAR 
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $post->delete();

        return redirect()->route('posts.index');
    }
}
