<?php

namespace App\Console\Commands;

use App\Models\Project;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportGithubProjects extends Command
{
    // Comando para digitar no terminal
    protected $signature = 'project:import-github {user : O usuário do GitHub}';

    // A descrição do que o comando faz
    protected $description = 'Importa repositórios públicos do GitHub para o Portfólio';

    public function handle()
    {
        $user = $this->argument('user');
        $this->info("Conectando ao GitHub de: {$user}...");

        // Faz a requisição à API do GitHub (ordena pelos mais recentes)
        $response = Http::withHeaders([
            'User-Agent' => 'NewtDevPortfolio/1.0',
            'Accept'     => 'application/vnd.github.v3+json',
        ])->get("https://api.github.com/users/{$user}/repos?sort=updated&per_page=100");

        if ($response->failed()) {
            $this->error('Falha ao conectar com o GitHub. Verifique o usuário.');
            return;
        }

        $repos = $response->json();
        $bar = $this->output->createProgressBar(count($repos));
        $bar->start();

        foreach ($repos as $repo) {
            // Pula forks 
            if ($repo['fork']) {
                $bar->advance();
                continue;
            }

            // Cria ou Atualiza o projeto no banco
            Project::updateOrCreate(
                ['slug' => Str::slug($repo['name'])], // Busca pelo Slug
                [
                    'title'       => $repo['name'],
                    'description' => $repo['description'] ?? 'Sem descrição definida.',
                    'tech_stack'  => $repo['language'] ?? 'Code',
                    'github_url'  => $repo['html_url'],
                    'stars'       => $repo['stargazers_count'],
                    // Pega a imagem social do GitHub automaticamente
                    'image_url'   => "https://opengraph.githubassets.com/1/{$user}/{$repo['name']}",
                    'featured'    => $repo['stargazers_count'] > 0, // Destaca se tiver estrela
                ]
            );

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Importação concluída com sucesso!');
    }
}
