<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Rythme;
use App\Models\Accessibilite;
use Illuminate\Support\Facades\Auth;
use App\Models\Conclusion;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    // Affiche la page d'accueil (Uniquement les articles PUBLICS)
    public function home()
    {
        $articles = Article::where('en_ligne', 1)
            ->orderBy('nb_vues', 'desc')
            ->take(8)
            ->get();

        return view('welcome', compact('articles'));
    }

    // Affiche la liste complète (Publics + Mes articles privés)
    public function index()
    {
        if (Auth::check()) {
            // Si je suis connecté : Je vois les articles en ligne OU les miens
            $articles = Article::where('en_ligne', 1)
                ->orWhere('user_id', Auth::id())
                ->latest()
                ->get();
        } else {
            // Si je suis invité : Je ne vois que les articles en ligne
            $articles = Article::where('en_ligne', 1)
                ->latest()
                ->get();
        }

        // Attention : assurez-vous d'avoir une vue 'articles.index' ou changez pour 'welcome' si vous réutilisez la même page
        return view('welcome', ['articles' => $articles]);
    }

    // Affiche un article seul (AVEC SÉCURITÉ)
    public function show($id)
    {
        $article = Article::findOrFail($id);

        // --- SÉCURITÉ AJOUTÉE ICI ---
        // Si l'article est privé (0) ET que ce n'est pas moi le créateur : INTERDIT
        if ($article->en_ligne == 0 && $article->user_id !== Auth::id()) {
            abort(403, "Vous n'avez pas l'autorisation de voir cette partition privée.");
        }

        $article->increment('nb_vues');

        return view('articles.show', compact('article'));
    }

    // --- CRÉATION ---

    public function create()
    {
        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.create', compact('rythmes', 'accessibilites', 'conclusions'));
    }

    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'required|image|max:2048',
            'media' => 'required|file|max:10240',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        // 2. Upload Image
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles/images', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        // 3. Upload Media
        if ($request->hasFile('media')) {
            $path = $request->file('media')->store('articles/medias', 'public');
            $validated['media'] = '/storage/' . $path;
        }

        // 4. Champs automatiques
        // On force l'ID utilisateur (si pas connecté, ça plantera, donc il faut être connecté)
        $validated['user_id'] = Auth::id();
        $validated['nb_vues'] = 0;

        // C'est ici que se décide si c'est public ou privé via la checkbox
        $validated['en_ligne'] = $request->has('en_ligne') ? 1 : 0;

        // 5. Création
        Article::create($validated);

        // 6. Redirection
        return redirect()->route('accueil')->with('success', 'Article créé avec succès !');
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        // --- ICI, J'AI SUPPRIMÉ LE BLOC IF QUI BLOQUAIT LES AUTRES UTILISATEURS ---
        // Désormais, n'importe qui connecté peut sauvegarder les modifications.

        // 1. Validation
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'media' => 'nullable|file|max:10240',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        // 2. Image (Si nouvelle image envoyée)
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles/images', 'public');
            $validated['image'] = '/storage/' . $path;
        } else {
            unset($validated['image']); // On garde l'ancienne
        }

        // 3. Média (Si nouveau fichier envoyé)
        if ($request->hasFile('media')) {
            $path = $request->file('media')->store('articles/medias', 'public');
            $validated['media'] = '/storage/' . $path;
        } else {
            unset($validated['media']); // On garde l'ancien
        }

        // 4. Checkbox En ligne
        $validated['en_ligne'] = $request->has('en_ligne') ? 1 : 0;

        // 5. Mise à jour
        $article->update($validated);

        return redirect()->route('articles.show', $article)->with('success', 'Article modifié par la communauté !');
    }
}