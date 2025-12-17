<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UserController;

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
    return redirect()->route('profil.index');
})->name('home');

// Authentification
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// GROUPE PROTÉGÉ : Seuls les utilisateurs connectés peuvent accéder à ces pages
Route::middleware(['auth'])->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
});


Route::get('/rythme/{rythme}', [ArticleController::class, 'rythme'])
    ->name('articles.rythme');

Route::get('/accessibilite/{accessibilite}', [ArticleController::class, 'accessibilite'])
    ->name('articles.accessibilite');

Route::get('/conclusion/{conclusion}', [ArticleController::class, 'conclusion'])
    ->name('articles.conclusion');


Route::resource('articles', ArticleController::class)->only(['index', 'show']);
// OU SI VOUS UTILISEZ LA MÉTHODE MANUELLE :
// Route::get('/', [ArticleController::class, 'home'])->name("accueil");
// Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');rce('articles', ArticleController::class);

Route::get('/user/{user}', [UserController::class, 'show'])->name('users.show');

Route::post('/user/{user}/follow', [UserController::class, 'toggleFollow'])
    ->middleware('auth')
    ->name('users.follow');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');

    Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
});