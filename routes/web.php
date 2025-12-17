<?php

use App\Http\Controllers\ProfilController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Auth;

// --------------------------------------------------------------------------
// 1. PAGES PUBLIQUES (Accessibles à tout le monde)
// --------------------------------------------------------------------------

// Accueil
Route::get('/', [ArticleController::class, 'home'])->name("accueil");

// Pages statiques
Route::get('/contact', function () { return view('contact'); })->name("contact");
Route::get('/home', function () { return view('home'); })->name("home");
Route::get('/test-vite', function () { return view('test-vite'); })->name("test-vite");

// Authentification (Login / Register)
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Lecture des articles
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');


// --------------------------------------------------------------------------
// 2. ESPACE MEMBRE (Nécessite d'être connecté)
// --------------------------------------------------------------------------

Route::middleware(['auth'])->group(function () {

    // --- CRÉATION ---
    // Affiche le formulaire
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    // Enregistre les données
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');

    // --- MODIFICATION (C'est ce qui vous manquait) ---
    // Affiche le formulaire de modification
    Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    // Enregistre la mise à jour (PUT)
    Route::put('/articles/{id}', [ArticleController::class, 'update'])->name('articles.update');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
});