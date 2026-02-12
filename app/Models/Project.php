<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Lista de campos que podem ser preenchidos
    protected $fillable = [
        'title',
        'slug',
        'description',
        'tech_stack',
        'github_url',
        'stars',
        'image_url',
        'featured',
    ];

    // Converte o campo 'featured' para booleano automaticamente ao ler do banco
    protected $casts = [
        'featured' => 'boolean',
    ];
}
