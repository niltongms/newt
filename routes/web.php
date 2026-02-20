<?php

use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\PublicPostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


//  ROTAS PÚBLICAS (Acesso livre para todos)
// Home Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Leitura de Artigos 
Route::get('/blog/{post:slug}', [PublicPostController::class, 'show'])->name('blog.show');


// ROTAS PROTEGIDAS (Apenas usuários logados/Admin)

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Principal
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // Gestão de Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Administração do Blog (Criar, Editar, Excluir)
    // O 'resource' cria automaticamente todas as rotas de admin (index, create, store, edit, update, destroy)
    Route::resource('posts', PostController::class);
});

require __DIR__ . '/auth.php';
