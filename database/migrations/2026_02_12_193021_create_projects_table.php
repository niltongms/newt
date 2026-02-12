<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Nome do Repositório
            $table->string('slug')->unique(); // URL amigável
            $table->text('description')->nullable(); // Descrição vinda do GitHub
            $table->string('tech_stack')->nullable(); // Linguagem principal (Java, PHP, etc)
            $table->string('github_url')->nullable(); // Link para o repo
            $table->string('image_url')->nullable(); // Imagem de capa (OpenGraph do GitHub)
            $table->integer('stars')->default(0); // Para ordenar por popularidade
            $table->boolean('featured')->default(false); // Destaque no Bento Grid
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
