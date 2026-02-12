<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content'); // Conteúdo do artigo
            $table->string('image_url')->nullable(); // Capa do post
            $table->boolean('is_published')->default(false); // Rascunho ou Publicado
            $table->timestamp('published_at')->nullable(); // Data de publicação
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Autor (Você)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
