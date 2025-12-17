<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Models\Article;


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

// GROUPE PROTÉGÉ : Seuls les utilisateurs connectés peuvent accéder à ces pages
Route::middleware(['auth'])->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
});

// Routes publiques (accessibles à tous)
Route::resource('articles', ArticleController::class)->only(['index', 'show']);
// OU SI VOUS UTILISEZ LA MÉTHODE MANUELLE :
// Route::get('/', [ArticleController::class, 'home'])->name("accueil");
// Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');rce('articles', ArticleController::class);