<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Post;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        //  CURADORIA TÉCNICA DE PROJETOS 
        $projects = Project::whereNotNull('description')
            ->where('description', '!=', 'Sem descrição definida.')
            ->whereNotIn('title', ['niltongms', 'newt']) // Remove perfis e o repo do site
            ->where(function ($query) {
                // Filtro Anti-Ruído: Remove atividades e exercícios acadêmicos
                $query->where('title', 'not like', '%atvd%')
                    ->where('title', 'not like', '%atividade%')
                    ->where('description', 'not like', '%atvd%')
                    ->where('description', 'not like', '%atividade%')
                    ->where('description', 'not like', '%exercício%');
            })
            ->orderByDesc('featured')   // Prioriza o que você marcou como destaque
            ->orderByDesc('stars')      // Popularidade
            ->orderByDesc('updated_at') // Recência
            ->take(6)                   // Limite para o Bento Grid
            ->get();

        //BUSCA DE ARTIGOS DO BLOG
        $posts = Post::where('is_published', true)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'projects' => $projects,
            'posts' => $posts,
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,
        ]);
    }
}
