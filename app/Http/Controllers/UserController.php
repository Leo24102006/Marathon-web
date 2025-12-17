<?php

namespace App\Http\Controllers;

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
}