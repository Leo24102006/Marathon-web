<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Conclusion;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Rythme;
use Illuminate\Support\Facades\Auth;


class ArticleController extends Controller
{
    use AuthorizesRequests;

    // Affiche la page d'accueil avec les 8 articles populaires
    public function home()
    {
        $query = Article::query();
        $query->where(function($q) {
            $q->where('en_ligne', 1);
            if (Auth::check()) {
                $q->orWhere('user_id', Auth::id());
            }
        });
        $articles = Article::where('en_ligne', 1)
            ->orderBy('nb_vues', 'desc')
            ->take(8)
            ->get();
        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();
        return view('welcome', compact('articles', 'rythmes', 'accessibilites', 'conclusions'));
    }
    public function index()
    {
        $articles = Article::all();
        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();
        return view('welcome', compact('articles', 'rythmes', 'accessibilites', 'conclusions'));    }

    // Affiche un article seul (C'est cette méthode qui manquait pour le lien)
    public function show($id)
    {
        $article = Article::findOrFail($id);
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
    public function rythme(Rythme $rythme)
    {
        return view('welcome', [
            'articles' => $rythme->articles,
            'title' => 'Genre : ' . $rythme->texte, // <--- ICI 'texte'
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all()
        ]);
    }

    public function accessibilite(Accessibilite $accessibilite)
    {
        return view('welcome', [
            'articles' => $accessibilite->articles,
            'title' => 'Accessibilité : ' . $accessibilite->texte, // <--- ICI 'texte'
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all()
        ]);
    }

    public function conclusion(Conclusion $conclusion)
    {
        return view('welcome', [
            'articles' => $conclusion->articles,
            'title' => 'Avis : ' . $conclusion->texte, // <--- ICI 'texte'
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all()
        ]);
    }
}