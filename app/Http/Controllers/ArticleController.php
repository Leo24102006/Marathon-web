<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Avis;
use App\Models\Conclusion;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Rythme;
use Illuminate\Support\Facades\Auth;
use Nette\Utils\Paginator;
class ArticleController extends Controller
{
    use AuthorizesRequests;

    public function home(Request $request)
    {
        $query = Article::query();
        $query->where(function($q) {
            $q->where('en_ligne', 1);
            if (Auth::check()) {
                $q->orWhere('user_id', Auth::id());
            }
        });
        if ($request->filled('rythme_id')) $query->where('rythme_id', $request->rythme_id);
        if ($request->filled('accessibilite_id')) $query->where('accessibilite_id', $request->accessibilite_id);
        if ($request->filled('conclusion_id')) $query->where('conclusion_id', $request->conclusion_id);

        $articles = $query->latest()->take(9)->get();

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('welcome', compact('articles', 'rythmes', 'accessibilites', 'conclusions'));
    }

    public function index(Request $request)
    {

        $query = Article::query();
        $query->where(function($q) {
            $q->where('en_ligne', 1);
            if (Auth::check()) {
                $q->orWhere('user_id', Auth::id());
            }
        });
        $articles = $query->get();
        $query = Article::where('en_ligne', 1);

        if ($request->filled('rythme_id')) $query->where('rythme_id', $request->rythme_id);
        if ($request->filled('accessibilite_id')) $query->where('accessibilite_id', $request->accessibilite_id);
        if ($request->filled('conclusion_id')) $query->where('conclusion_id', $request->conclusion_id);

        $articles = $query->latest()->paginate(12);

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.index', compact('articles', 'rythmes', 'accessibilites', 'conclusions'));
    }

    public function show($id)
    {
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

        return redirect()->route('articles.index')
        ->with('success', 'Article créé avec succès !');
    }

    // --- MODIFICATION ---
    public function edit($id)
    {
        $article = Article::findOrFail($id);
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

        return redirect()->route('articles.index')
        ->with('success', 'Article modifié avec succès !');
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
            'title' => 'Genre : ' . $rythme->texte,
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
            'title' => 'Accessibilité : ' . $accessibilite->texte,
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
            'title' => 'Avis : ' . $conclusion->texte,
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all()
        ]);
    }

    public function like($id)
    {
        $article = Article::findOrFail($id);
        $userId = Auth::id();
        $existingVote = $article->likes()->where('user_id', $userId)->first();

        if ($existingVote) {
            if ($existingVote->pivot->nature == 1) {
                $article->likes()->detach($userId);
            } else {
                $article->likes()->updateExistingPivot($userId, ['nature' => 1]);
            }
        } else {
            $article->likes()->attach($userId, ['nature' => 1]);
        }

        // On renvoie les nouvelles infos au JavaScript
        return response()->json([
            'likes' => $article->getLikesCountAttribute(),
            'dislikes' => $article->getDislikesCountAttribute(),
            'status' => $article->getCurrentUserVoteAttribute()
        ]);
    }

    public function dislike($id)
    {
        $article = Article::findOrFail($id);
        $userId = Auth::id();
        $existingVote = $article->likes()->where('user_id', $userId)->first();

        if ($existingVote) {
            if ($existingVote->pivot->nature == 0) {
                $article->likes()->detach($userId);
            } else {
                $article->likes()->updateExistingPivot($userId, ['nature' => 0]);
            }
        } else {
            $article->likes()->attach($userId, ['nature' => 0]);
        }

        return response()->json([
            'likes' => $article->getLikesCountAttribute(),
            'dislikes' => $article->getDislikesCountAttribute(),
            'status' => $article->getCurrentUserVoteAttribute()
        ]);
    }

    public function storeAvis(Request $request, $id)
    {
        // 1. Validation
        $request->validate([
            'contenu' => 'required|string|max:1000',
        ]);

        Avis::create([
            'contenu' => $request->contenu,
            'user_id' => Auth::id(),
            'article_id' => $id,
        ]);

        // 3. Redirection
        return back()->with('success', 'Merci pour votre commentaire !');
    }

    public function downloadMarkdown($id)
    {
        $article = Article::findOrFail($id);

        // 1. Construction du contenu Markdown
        $content = "# " . $article->titre . "\n\n";
        $content .= "**Auteur :** " . ($article->user->name ?? 'Inconnu') . "\n";
        $content .= "**Date de publication :** " . $article->created_at->format('d/m/Y') . "\n";
        $content .= "**Lien original :** " . route('articles.show', $article->id) . "\n\n";

        $content .= "---\n\n"; // Séparateur horizontal

        $content .= "## Résumé\n\n";
        $content .= $article->resume . "\n\n";

        $content .= "## Contenu\n\n";
        $content .= $article->texte . "\n\n";

        // Ajout des caractéristiques
        $content .= "---\n\n";
        $content .= "### Caractéristiques\n";
        $content .= "- **Genre :** " . ($article->rythme->texte ?? 'Non défini') . "\n";
        $content .= "- **Accessibilité :** " . ($article->accessibilite->texte ?? 'Non défini') . "\n";
        $content .= "- **Avis global :** " . ($article->conclusion->texte ?? 'Non défini') . "\n";

        // 2. Génération du nom de fichier (ex: mon-super-article.md)
        $filename = \Illuminate\Support\Str::slug($article->titre) . '.md';

        // 3. Retourne le fichier en téléchargement
        return response($content)
            ->header('Content-Type', 'text/markdown')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
}