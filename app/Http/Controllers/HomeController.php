<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        // CURADORIA AUTOMÁTICA DE PROJETOS:
        // 1. Filtra projetos que têm descrição válida (evita projetos vazios)
        // 2. Remove o repositório de perfil (niltongms e o projeto newt) para não poluir o grid
        // 3. Ordena por: Destaque Manual > Estrelas > Mais Recentes
        // 4. Limita a 6 projetos para o Bento Grid perfeito

        $projects = Project::whereNotNull('description')
            ->where('description', '!=', 'Sem descrição definida.')
            ->where('title', '!=', 'niltongms')
            ->where('title', '!=', 'newt')
            ->orderByDesc('featured')
            ->orderByDesc('stars')
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'projects' => $projects,
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,
        ]);
    }
}
