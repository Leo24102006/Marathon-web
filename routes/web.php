<?php

use App\Http\Controllers\ProfilController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;

// --- 1. PAGES PUBLIQUES ---

// Accueil
Route::get('/', [ArticleController::class, 'home'])->name("accueil");
Route::get('/home', function () {
    return redirect()->route('profil.index');
})->name('home');

// Pages statiques
Route::get('/contact', function () { return view('contact'); })->name("contact");
Route::get('/test-vite', function () { return view('test-vite'); })->name("test-vite");

// Authentification
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Lecture liste des articles
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

// Filtres (Rythme, Accessibilité, Conclusion)
Route::get('/rythme/{rythme}', [ArticleController::class, 'rythme'])->name('articles.rythme');
Route::get('/accessibilite/{accessibilite}', [ArticleController::class, 'accessibilite'])->name('articles.accessibilite');
Route::get('/conclusion/{conclusion}', [ArticleController::class, 'conclusion'])->name('articles.conclusion');

// Profil public d'un utilisateur
Route::get('/user/{user}', [UserController::class, 'show'])->name('users.show');


// --- 2. ESPACE MEMBRE (Nécessite d'être connecté) ---

Route::middleware(['auth'])->group(function () {

    // ARTICLES : CRÉATION
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');

    // ARTICLES : MODIFICATION (C'est ici que ça manquait !)
    Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{id}', [ArticleController::class, 'update'])->name('articles.update');

    // PROFIL UTILISATEUR
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // SUIVRE UN UTILISATEUR
    Route::post('/user/{user}/follow', [UserController::class, 'toggleFollow'])->name('users.follow');

    Route::post('/articles/{id}/like', [ArticleController::class, 'like'])->name('articles.like');
    Route::post('/articles/{id}/dislike', [ArticleController::class, 'dislike'])->name('articles.dislike');
    Route::post('/articles/{id}/avis', [ArticleController::class, 'storeAvis'])->name('articles.avis.store');

    Route::delete('/articles/{id}', [ArticleController::class, 'destroy'])->name('articles.destroy');
});


// --- 3. ROUTES "WILDCARD" (À la fin !) ---

Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/articles/{id}/download', [ArticleController::class, 'downloadMarkdown'])->name('articles.download');