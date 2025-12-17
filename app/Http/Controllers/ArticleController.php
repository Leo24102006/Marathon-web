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
    public function home(Request $request)
    {
        $query = Article::query();
        $query->where(function($q) {
            $q->where('en_ligne', 1);
            if (Auth::check()) {
                $q->orWhere('user_id', Auth::id());
            }
        });

        if ($request->filled('rythme_id')) {
            $query->where('rythme_id', $request->rythme_id);
        }

        if ($request->filled('accessibilite_id')) {
            $query->where('accessibilite_id', $request->accessibilite_id);
        }

        if ($request->filled('conclusion_id')) {
            $query->where('conclusion_id', $request->conclusion_id);
        }

        $articles = $query->latest()->take(9)->get();

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();
        return view('welcome', compact('articles', 'rythmes', 'accessibilites', 'conclusions'));
    }
    public function index()
    {
        $query = Article::query();
        $query->where(function($q) {
            $q->where('en_ligne', 1);
            if (Auth::check()) {
                $q->orWhere('user_id', Auth::id());
            }
        });
        $articles = $query->get();
        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();
        return view('welcome', compact('articles', 'rythmes', 'accessibilites', 'conclusions'));    }



    public function show($id)
    {
        //Protege pour pas voir un article hors ligne en deviant l'ID
        $article = Article::where('id', $id)
            ->where(function($q) {
                $q->where('en_ligne', 1);
                if (Auth::check()) {
                    $q->orWhere('user_id', Auth::id());
                }
            })
            ->firstOrFail();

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

        $validated['user_id'] = Auth::id();
        $validated['nb_vues'] = 0;
        $validated['en_ligne'] = $request->has('en_ligne') ? 1 : 0; // Checkbox

        Article::create($validated);

        return redirect()->route('accueil')->with('success', 'Article créé avec succès !');
    }


    public function edit($id)
    {
        $article = Article::findOrFail($id);
        if ($article->user_id !== Auth::id()) {
            abort(403, "Vous n'avez pas le droit de modifier cet article.");
        }

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.edit', compact('article', 'rythmes', 'accessibilites', 'conclusions'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }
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
        $articles = $rythme->articles()
            ->where(function($q) {
                $q->where('en_ligne', 1);
                if (Auth::check()) {
                    $q->orWhere('user_id', Auth::id());
                }
            })
            ->get();
        return view('welcome', [
            'articles' => $articles,
            'title' => 'Genre : ' . $rythme->texte, // <--- ICI 'texte'
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all()
        ]);
    }

    public function accessibilite(Accessibilite $accessibilite)
    {
        $articles = $accessibilite->articles()
            ->where(function($q) {
                $q->where('en_ligne', 1);
                if (Auth::check()) {
                    $q->orWhere('user_id', Auth::id());
                }
            })
            ->get();
        return view('welcome', [
            'articles' => $articles,
            'title' => 'Accessibilité : ' . $accessibilite->texte, // <--- ICI 'texte'
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all()
        ]);
    }

    public function conclusion(Conclusion $conclusion)
    {
        $articles = $conclusion->articles()
            ->where(function($q) {
                $q->where('en_ligne', 1);
                if (Auth::check()) {
                    $q->orWhere('user_id', Auth::id());
                }
            })
            ->get();
        return view('welcome', [
            'articles' => $articles,
            'title' => 'Avis : ' . $conclusion->texte, // <--- ICI 'texte'
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all()
        ]);
    }
}