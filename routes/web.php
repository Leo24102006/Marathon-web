<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfilController;

// Route Accueil
Route::get('/', [ArticleController::class, 'home'])->name("accueil");


// Autres pages statiques
Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('home');
})->name("home");

// Authentification
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');

    Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
});