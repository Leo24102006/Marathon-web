<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Conclusion;
use App\Models\Rythme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show(User $user)
    {
        $user->load(['mesArticles', 'likes', 'suiveurs', 'suivis']);

        return view('users.show', compact('user'));
    }

    public function toggleFollow(User $user)
    {
        if (Auth::id() === $user->id) {
            return back();
        }
        $me = Auth::user();

        $me->suivis()->toggle($user->id);

        return back();
    }
    public function index(Request $request)
    {
        $query = User::query();

        $query->whereHas('mesArticles', function($q) use ($request) {
            $q->where('en_ligne', 1);

            if ($request->filled('rythme_id')) {
                $q->where('rythme_id', $request->rythme_id);
            }
            if ($request->filled('accessibilite_id')) {
                $q->where('accessibilite_id', $request->accessibilite_id);
            }
            if ($request->filled('conclusion_id')) {
                $q->where('conclusion_id', $request->conclusion_id);
            }
        });

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $users = $query->withCount([
            'mesArticles as articles_count' => function($q) {
                $q->where('en_ligne', 1);
            },
            'avis as commentaires_count',
            'likesRecus as total_likes' => function($q) {
                $q->where('nature', 1);
            },
            'likesRecus as total_dislikes' => function($q) {
                $q->where('nature', 0);
            }
        ])
            ->orderBy('articles_count', 'desc') // Trie par les plus actifs
            ->get();

        // Données pour remplir les menus déroulants des filtres
        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('users.index', compact('users', 'rythmes', 'accessibilites', 'conclusions'));
    }
}