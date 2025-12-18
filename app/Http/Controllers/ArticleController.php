<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Avis;
use App\Models\Conclusion;
use App\Models\Rythme;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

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

        // --- BLOC DES FILTRES (Reste inchangé) ---
        if ($request->filled('rythme_id')) {
            $query->where('rythme_id', $request->rythme_id);
        }
        if ($request->filled('accessibilite_id')) {
            $query->where('accessibilite_id', $request->accessibilite_id);
        }
        if ($request->filled('conclusion_id')) {
            $query->where('conclusion_id', $request->conclusion_id);
        }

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
            'media' => 'required|url',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles/images', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        $validated['user_id'] = Auth::id();
        $validated['nb_vues'] = 0;
        $validated['en_ligne'] = $request->has('en_ligne') ? 1 : 0;

        Article::create($validated);

        return redirect()->route('articles.index')
        ->with('success', 'Article créé avec succès !');
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);

        if ($article->user_id !== Auth::id()) {
            abort(403);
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

            // MODIFICATION ICI : On attend un fichier (file) et non une URL
            // On le rend 'nullable' pour ne pas obliger à le changer à chaque fois
            'media' => 'nullable|file|mimes:mp3,wav,ogg|max:20480',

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

        // GESTION DU FICHIER AUDIO (MP3)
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
    public function destroy($id) {
        $article = Article::findOrFail($id);
        
        // On compare l'ID de l'utilisateur connecté avec le user_id de l'article
        if ($article->user_id !== Auth::id()) {
            abort(403, "Vous n'êtes pas autorisé à supprimer cet article.");
        }
        
        if ($article->image) {
            // On retire le '/storage/' du début pour avoir le chemin relatif
            $path = str_replace('/storage/', '', $article->image);
            Storage::disk('public')->delete($path);
        }
        
        $article->delete();

        return redirect()->route('accueil')->with('success', 'Article supprimé avec succès !');

}
    public function rythme(Rythme $rythme)
    {
        return $this->filtreVieux($rythme->articles(), 'Genre : ' . $rythme->texte);
    }

    public function accessibilite(Accessibilite $accessibilite)
    {
        return $this->filtreVieux($accessibilite->articles(), 'Accessibilité : ' . $accessibilite->texte);
    }

    public function conclusion(Conclusion $conclusion)
    {
        return $this->filtreVieux($conclusion->articles(), 'Avis : ' . $conclusion->texte);
    }

    private function filtreVieux($relation, $titre) {
        $articles = $relation->where(function($q) {
            $q->where('en_ligne', 1);
            if (Auth::check()) {
                $q->orWhere('user_id', Auth::id());
            }
        })->get();

        return view('welcome', [
            'articles' => $articles,
            'title' => $titre,
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all()
        ]);
    }

    public function like($id)
    {
        $article = Article::findOrFail($id);
        $userId = Auth::id();

        // On regarde si l'utilisateur a déjà voté pour cet article
        $existingVote = $article->likes()->where('user_id', $userId)->first();

        if ($existingVote) {
            if ($existingVote->pivot->nature == 1) {
                // Il avait déjà Liké : on annule le vote (Toggle)
                $article->likes()->detach($userId);
            } else {
                // Il avait Disliké : on change en Like (Mise à jour nature = 1)
                $article->likes()->updateExistingPivot($userId, ['nature' => 1]);
            }
        } else {
            // Aucun vote : on crée un Like (nature = 1)
            $article->likes()->attach($userId, ['nature' => 1]);
        }

        return back();
    }

    public function dislike($id)
    {
        $article = Article::findOrFail($id);
        $userId = Auth::id();

        $existingVote = $article->likes()->where('user_id', $userId)->first();

        if ($existingVote) {
            if ($existingVote->pivot->nature == 0) {
                // Il avait déjà Disliké : on annule le vote (Toggle)
                $article->likes()->detach($userId);
            } else {
                // Il avait Liké : on change en Dislike (Mise à jour nature = 0)
                $article->likes()->updateExistingPivot($userId, ['nature' => 0]);
            }
        } else {
            // Aucun vote : on crée un Dislike (nature = 0)
            $article->likes()->attach($userId, ['nature' => 0]);
        }

        return back();
    }

    public function storeAvis(Request $request, $id)
    {
        $request->validate([
            'contenu' => 'required|string|max:1000',
        ]);

        Avis::create([
            'contenu' => $request->contenu,
            'user_id' => Auth::id(),
            'article_id' => $id,
        ]);

        return back()->with('success', 'Merci pour votre commentaire !');
    }

    public function downloadMarkdown($id)
    {
        $article = Article::findOrFail($id);

        $content = "# " . $article->titre . "\n\n";
        $content .= "**Auteur :** " . ($article->user->name ?? 'Inconnu') . "\n";
        $content .= "**Date de publication :** " . $article->created_at->format('d/m/Y') . "\n";
        $content .= "**Lien original :** " . route('articles.show', $article->id) . "\n\n";

        $content .= "---\n\n";

        $content .= "## Résumé\n\n";
        $content .= $article->resume . "\n\n";

        $content .= "## Contenu\n\n";
        $content .= $article->texte . "\n\n";

        $content .= "---\n\n";
        $content .= "### Caractéristiques\n";
        $content .= "- **Genre :** " . ($article->rythme->texte ?? 'Non défini') . "\n";
        $content .= "- **Accessibilité :** " . ($article->accessibilite->texte ?? 'Non défini') . "\n";
        $content .= "- **Avis global :** " . ($article->conclusion->texte ?? 'Non défini') . "\n";
        $content .= "- **Média associé :** " . $article->media . "\n";

        $filename = Str::slug($article->titre) . '.md';

        return response($content)
            ->header('Content-Type', 'text/markdown')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
}