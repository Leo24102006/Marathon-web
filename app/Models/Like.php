<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    protected $table = 'likes';

    // Indique les colonnes que l'on peut remplir
    protected $fillable = ['user_id', 'article_id', 'nature'];
}
