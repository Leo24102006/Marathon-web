<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function editeur() {
        return $this->belongsTo(User::class, "user_id");
    }

    public function avis() {
        return $this->hasMany(Avis::class);
    }

    public function likes() {
        return $this->belongsToMany(User::class, 'likes')->withPivot("nature");
    }

    public function accessibilite() {
        return $this->belongsTo(Accessibilite::class);
    }
    

    public function conclusion() {
        return $this->belongsTo(Conclusion::class);
    }

    public function rythme() {
        return $this->belongsTo(Rythme::class);
    }

    // Compte le nombre total de J'aime (nature = 1)
    public function getLikesCountAttribute()
    {
        return $this->likes()->wherePivot('nature', 1)->count();
    }

    // Compte le nombre total de Je n'aime pas (nature = 0)
    public function getDislikesCountAttribute()
    {
        return $this->likes()->wherePivot('nature', 0)->count();
    }

    // Récupère le choix de l'utilisateur connecté (1, 0 ou null)
    public function getCurrentUserVoteAttribute()
    {
        if (!auth()->check()) return null;

        $vote = $this->likes()->where('user_id', auth()->id())->first();

        // Si vote existe, on renvoie la nature (1 ou 0), sinon null
        return $vote ? $vote->pivot->nature : null;
    }


}
