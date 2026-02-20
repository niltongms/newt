<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $projects = Cache::remember('github_projects_v3', 86400, function () {
            $response = Http::withToken(config('services.github.token'))
                ->get("https://api.github.com/users/niltongms/repos", [
                    'per_page' => 100,
                    'sort' => 'updated'
                ]);

            if ($response->failed()) {
                return [];
            }

            return collect($response->json())
                //  FILTRAGEM BÁSICA
                ->filter(fn($repo) => !empty($repo['description']))
                ->filter(fn($repo) => !in_array(strtolower($repo['name']), ['niltongms', 'newt']))

                // FILTRO ANTI-RUÍDO
                ->reject(function ($repo) {
                    $content = strtolower($repo['name'] . ' ' . $repo['description']);
                    return str_contains($content, 'atvd') ||
                        str_contains($content, 'atividade') ||
                        str_contains($content, 'exercício');
                })

                //PROCESSAMENTO INTELIGENTE (Detetive de Tecnologia)
                ->map(function ($repo) {
                    $language = $repo['language'];

                    if ($language === 'HTML' || $language === 'CSS' || $language === null) {
                        $topics = $repo['topics'] ?? [];

                        $searchContext = strtolower(
                            $repo['name'] . ' ' .
                                ($repo['description'] ?? '') . ' ' .
                                implode(' ', $topics)
                        );

                        // Lista de prioridade: Chave = Nome Bonito, Valor = Termos de busca
                        $techMap = [
                            'Laravel'    => ['laravel', 'blade'],
                            'Spring Boot' => ['spring', 'java'], // Se tiver Spring, ganha de Java puro
                            'Java'       => ['java'],
                            'Vue.js'     => ['vue', 'vuejs', 'nuxt'],
                            'React'      => ['react', 'reactjs', 'nextjs'],
                            'Angular'    => ['angular'],
                            'Python'     => ['python', 'django', 'flask'],
                            'Node.js'    => ['node', 'nodejs', 'express'],
                            'PHP'        => ['php'],
                            'JavaScript' => ['javascript', 'js'],
                            'TypeScript' => ['typescript', 'ts'],
                            'Docker'     => ['docker'],
                            'SQL'        => ['sql', 'mysql', 'postgres']
                        ];

                        foreach ($techMap as $display => $terms) {
                            foreach ($terms as $term) {
                                if (str_contains($searchContext, $term)) {
                                    $language = $display;
                                    break 2;
                                }
                            }
                        }
                    }

                    // SCORE DE COMPLEXIDADE
                    // Tamanho (KB) + (Estrelas * 1000). Estrelas têm peso enorme agora.
                    $score = ($repo['size'] ?? 0) + (($repo['stargazers_count'] ?? 0) * 1000);

                    return [
                        'id' => $repo['id'],
                        'title' => $repo['name'],
                        'description' => $repo['description'],
                        'github_url' => $repo['html_url'],
                        'stars' => $repo['stargazers_count'],
                        'tech_stack' => $language ?? 'Code',
                        'score' => $score,
                    ];
                })

                // ORDENAÇÃO
                ->sortByDesc('score')
                ->take(6)
                ->values()
                ->toArray();
        });

        // BLOG POSTS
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
