<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController; // Important

// Route Accueil
Route::get('/', [ArticleController::class, 'home'])->name("accueil");

// Route Détail d'un article (Celle qui causait l'erreur 500)
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

// Autres pages statiques
Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/about', function () {
    return view('about');
});

// Authentification
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');