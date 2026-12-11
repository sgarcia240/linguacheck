<?php

use App\Http\Controllers\CorrectionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', fn () => redirect()->route('posts.index'));
Route::get('/dashboard', fn () => redirect()->route('posts.index'))->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::post('posts/{post}/corrections', [CorrectionController::class, 'store'])->name('corrections.store');

    // Rutas internas para crear usuarios
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
// Gestión de usuarios (solo administrador)
    Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

require __DIR__.'/auth.php';