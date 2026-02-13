<?php

use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\PublicPostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


// Rota Principal (Home) - Pública
Route::get('/', [HomeController::class, 'index'])->name('home');

// Dashboard (Área Administrativa)
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rotas Protegidas 
Route::middleware('auth')->group(function () {
    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Blog Admin 
    Route::resource('posts', PostController::class);

    // Post

    Route::get('/artigo/{post:slug}', [PublicPostController::class, 'show'])->name('blog.show');
});

require __DIR__ . '/auth.php';
