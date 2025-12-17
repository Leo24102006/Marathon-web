<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Rythme;
use App\Models\Accessibilite;
use App\Models\Conclusion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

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

    // Affiche la liste complète
    public function index()
    {
        $articles = Article::all();
        return view('articles.index', compact('articles'));
    }

    // Affiche un article seul
    public function show($id)
    {
        $article = Article::findOrFail($id);

        // On incrémente le compteur de vues à chaque visite
        $article->increment('nb_vues');

        return view('articles.show', compact('article'));
    }

    // --- AJOUTS POUR LA CRÉATION ---

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        // On récupère les données pour les listes déroulantes (Select)
        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.create', compact('rythmes', 'accessibilites', 'conclusions'));
    }

    /**
     * Enregistre le nouvel article en base de données
     */
    public function store(Request $request)
    {
        // 1. Validation des données du formulaire
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'required|image|max:2048', // Max 2 Mo
            'media' => 'required|file|max:10240', // Max 10 Mo
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
            // 'en_ligne' est géré plus bas
        ]);

        // 2. Gestion de l'upload de l'Image
        if ($request->hasFile('image')) {
            // Stocke dans storage/app/public/articles/images
            $path = $request->file('image')->store('articles/images', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        // 3. Gestion de l'upload du Média (Audio/Partition)
        if ($request->hasFile('media')) {
            // Stocke dans storage/app/public/articles/medias
            $path = $request->file('media')->store('articles/medias', 'public');
            $validated['media'] = '/storage/' . $path;
        }

        // 4. Ajout des champs automatiques
        $validated['user_id'] = Auth::id(); // L'utilisateur connecté
        $validated['nb_vues'] = 0;
        $validated['en_ligne'] = $request->has('en_ligne') ? 1 : 0; // Checkbox

        // 5. Création de l'article
        Article::create($validated);

        // 6. Redirection
        return redirect()->route('accueil')->with('success', 'Article créé avec succès !');
    }
}