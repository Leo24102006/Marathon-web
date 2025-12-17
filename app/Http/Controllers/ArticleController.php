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

    // Affiche la page d'accueil avec les 8 articles populaires
    public function home(Request $request)
    {
        // 1. On commence une requête sur les articles en ligne
        $query = Article::where('en_ligne', 1);

        // 2. Si on a reçu un filtre "rythme_id", on l'ajoute
        if ($request->filled('rythme_id')) {
            $query->where('rythme_id', $request->rythme_id);
        }

        // 3. Si on a reçu un filtre "accessibilite_id", on l'ajoute
        if ($request->filled('accessibilite_id')) {
            $query->where('accessibilite_id', $request->accessibilite_id);
        }

        // 4. Si on a reçu un filtre "conclusion_id", on l'ajoute
        if ($request->filled('conclusion_id')) {
            $query->where('conclusion_id', $request->conclusion_id);
        }

        // 5. On récupère les résultats finaux + les listes pour les menus
        $articles = $query->orderBy('nb_vues', 'desc')->get(); // Ou ->paginate(10)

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
        $validated['en_ligne'] = $request->has('en_ligne') ? 1 : 0; // Checkbox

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