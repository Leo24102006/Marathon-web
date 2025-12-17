<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Conclusion;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Rythme;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    // Affiche la page d'accueil avec les 8 articles populaires
    public function home()
    {
        $articles = Article::where('en_ligne', 1)
            ->orderBy('nb_vues', 'desc')
            ->take(8)
            ->get();

        return view('welcome', compact('articles'));
    }
    public function index()
    {
        $articles = Article::all();

        return view('welcome', ['articles' => $articles]);
    }

    // Affiche un article seul (C'est cette méthode qui manquait pour le lien)
    public function show($id)
    {
        $article = Article::findOrFail($id);
        $article->increment('nb_vues');

        return view('articles.show', compact('article'));
    }
    public function rythme(Rythme $rythme)
    {
        return view('welcome', [
            'articles' => $rythme->articles,
            'title' => 'Genre : ' . $rythme->nom
        ]);
    }
    public function accessibilite(Accessibilite $accessibilite)
    {
        return view('welcome', [
            'articles' => $accessibilite->articles,
            'title' => 'Accessibilité : ' . $accessibilite->nom
        ]);
    }
    public function conclusion(Conclusion $conclusion)
    {
        return view('welcome', [
            'articles' => $conclusion->articles,
            'title' => 'Conclusion : ' . $conclusion->nom
        ]);
    }
}