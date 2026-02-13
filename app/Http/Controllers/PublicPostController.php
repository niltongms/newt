<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class PublicPostController extends Controller
{
    public function show(Post $post)
    {
        if (!$post->is_published && Auth::id() !== $post->user_id) {
            abort(404);
        }

        return Inertia::render('Blog/Show', [
            'post' => $post,
        ]);
    }
}
