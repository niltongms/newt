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
        // CURADORIA TÉCNICA DE PROJETOS:
        // 1. Filtra projetos com descrições válidas.
        // 2. Remove repositórios de perfil ou do próprio site (niltongms, newt).
        // 3. Limpa ruídos de atividades acadêmicas (atvd, atividade, exercício).
        // 4. Prioriza destaques manuais (featured) e popularidade (stars).

        $projects = Project::whereNotNull('description')
            ->where('description', '!=', 'Sem descrição definida.')
            ->where('title', '!=', 'niltongms')
            ->where('title', '!=', 'newt')
            // Filtro Anti-Ruído 
            ->where(function ($query) {
                $query->where('title', 'not like', '%atvd%')
                    ->where('title', 'not like', '%atividade%')
                    ->where('description', 'not like', '%atvd%')
                    ->where('description', 'not like', '%atividade%')
                    ->where('description', 'not like', '%exercício%');
            })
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
