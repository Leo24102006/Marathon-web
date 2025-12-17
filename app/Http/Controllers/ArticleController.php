<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Rythme;
use App\Models\Accessibilite;
use App\Models\Conclusion;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    // Affiche la page d'accueil
    public function home()
    {
        $articles = Article::where('en_ligne', 1)
            ->orderBy('nb_vues', 'desc')
            ->take(8)
            ->get();

        return view('welcome', compact('articles'));
    }

    // Affiche la liste
    public function index()
    {
        if (Auth::check()) {
            $articles = Article::where('en_ligne', 1)
                ->orWhere('user_id', Auth::id())
                ->latest()
                ->get();
        } else {
            $articles = Article::where('en_ligne', 1)
                ->latest()
                ->get();
        }

        return view('welcome', ['articles' => $articles]);
    }

    // Affiche un article
    public function show($id)
    {
        $article = Article::findOrFail($id);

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

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles/images', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        if ($request->hasFile('media')) {
            $path = $request->file('media')->store('articles/medias', 'public');
            $validated['media'] = '/storage/' . $path;
        }

        $validated['user_id'] = Auth::id();
        $validated['nb_vues'] = 0;
        $validated['en_ligne'] = $request->has('en_ligne') ? 1 : 0;

        Article::create($validated);

        return redirect()->route('accueil')->with('success', 'Article créé avec succès !');
    }

    // --- MODIFICATION (C'est ce bloc qui manquait) ---

    public function edit($id)
    {
        $article = Article::findOrFail($id);

        // Pas de restriction d'auteur (Mode Wiki)

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.edit', compact('article', 'rythmes', 'accessibilites', 'conclusions'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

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

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles/images', 'public');
            $validated['image'] = '/storage/' . $path;
        } else {
            unset($validated['image']);
        }

        if ($request->hasFile('media')) {
            $path = $request->file('media')->store('articles/medias', 'public');
            $validated['media'] = '/storage/' . $path;
        } else {
            unset($validated['media']);
        }

        $validated['en_ligne'] = $request->has('en_ligne') ? 1 : 0;

        $article->update($validated);

        return redirect()->route('articles.show', $article)->with('success', 'Article modifié avec succès !');
    }
}