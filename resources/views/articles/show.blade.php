<x-layout.app>
             <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

    <div class="blanc2"></div>
    <div class="article-page largeur_maximum">
    <a href="{{ route('accueil') }}" class="article-back">← Retour à l'accueil</a>

        <h1 class="article-title-main">{{ $article->titre }}</h1>

        <div class="article-image-main">
            <img src="{{ asset($article->image) }}" alt="Image de {{ $article->titre }}">
        </div>

        <div class="article-meta">
            <p>
                <strong>Publié le :</strong> {{ $article->created_at->format('d/m/Y') }}<br>

                <strong>Créé par :</strong>
                @if($article->user)
                    <a href="{{ route('users.show', $article->user) }}" class="article-author">
                        {{ $article->user->name }}
                    </a>
                @else
                    Inconnu
                @endif
            </p>

            <span class="article-views">{{ $article->nb_vues }} vues</span>
        </div>

        <p class="article-status">
            <strong>Statut :</strong>
            {{ $article->en_ligne ? 'Public' : 'Privé / Brouillon' }}
        </p>

        <h3 class="article-section-title">Caractéristiques</h3>
        <ul class="article-features">
            <li><strong>Rythme :</strong> {{ $article->rythme->texte ?? 'Non défini' }}</li>
            <li><strong>Accessibilité :</strong> {{ $article->accessibilite->texte ?? 'Non défini' }}</li>
            <li><strong>Conclusion :</strong> {{ $article->conclusion->texte ?? 'Non défini' }}</li>
        </ul>



        <h3 class="article-section-title">Contenu</h3>
        <div class="article-content">{{ $article->texte }}</div>

        <div class="article-media">
            <strong>Fichier joint :</strong>
            <a href="{{ asset($article->media) }}" target="_blank">Télécharger / Voir</a>
        </div>
    <div style="background-color: #eee; padding: 15px; margin-top: 20px; border-radius: 5px;">
        <strong style="display: block; margin-bottom: 10px;">Écouter l'extrait (Audio) :</strong>

        <audio controls style="width: 100%;">
            <source src="{{ $article->media }}">

            Votre navigateur ne supporte pas le lecteur audio.
            <a href="{{ $article->media }}">Cliquez ici pour télécharger.</a>
        </audio>

        <div style="margin-top: 8px; font-size: 0.85em; text-align: right;">
            <a href="{{ $article->media }}" target="_blank" style="color: #666; text-decoration: underline;">
                Ouvrir le fichier directement
            </a>
        </div>
    </div>



    <div class="article-votes" style="margin: 20px 0; padding: 15px; background-color: #f8f9fa; border: 1px solid #ddd; border-radius: 8px; display: inline-block;">

        <div style="display: flex; gap: 15px; align-items: center;">

            <form action="{{ route('articles.like', $article->id) }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit"
                        style="border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 1rem;
                    background-color: {{ $article->current_user_vote === 1 ? '#d4edda' : '#e2e6ea' }};
                    color: {{ $article->current_user_vote === 1 ? '#155724' : '#6c757d' }};">
                    👍 {{ $article->likes_count }}
                </button>
            </form>

            <form action="{{ route('articles.dislike', $article->id) }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit"
                        style="border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 1rem;
                    background-color: {{ $article->current_user_vote === 0 ? '#f8d7da' : '#e2e6ea' }};
                    color: {{ $article->current_user_vote === 0 ? '#721c24' : '#6c757d' }};">
                    👎 {{ $article->dislikes_count }}
                </button>
            </form>

        </div>

        @guest
            <p style="font-size: 0.8em; color: gray; margin-top: 8px; margin-bottom: 0;">
                <a href="{{ route('login') }}" style="color: blue;">Connectez-vous</a> pour donner votre avis.
            </p>
        @endguest
    </div>
    <hr style="margin-top: 40px; border-top: 2px solid #eee;">

    <div class="article-comments" style="margin-top: 30px;">

        <h2>Commentaire(s) ({{ $article->avis->count() }})</h2>

        <div class="comment-form" style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #ddd;">
            @auth
                <form action="{{ route('articles.avis.store', $article->id) }}" method="POST">
                    @csrf

                    <div style="margin-bottom: 10px;">
                        <label for="contenu" style="font-weight: bold;">Ajouter un commentaire :</label>
                        <textarea name="contenu" id="contenu" rows="3" required
                                  placeholder="Partagez votre avis sur cet article..."
                                  style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-top: 5px; font-family: sans-serif;"></textarea>
                    </div>

                    <button type="submit"
                            style="background-color: black; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                        Publier
                    </button>
                </form>
            @else
                <p style="margin: 0; color: #555;">
                    Vous devez être <a href="{{ route('login') }}" style="color: blue; text-decoration: underline;">connecté</a>
                    pour laisser un commentaire.
                </p>
            @endauth
        </div>
        <div class="comment-list">
            @forelse($article->avis->sortByDesc('created_at') as $avis)

                <div style="border-bottom: 1px solid #eee; padding: 15px 0;">
                    <div style="margin-bottom: 5px; display: flex; align-items: center; gap: 10px;">
                        <strong style="font-size: 1.1em;">
                            @if($avis->user)
                                <a href="{{ route('users.show', $avis->user) }}" style="color: inherit; text-decoration: none;">
                                    {{ $avis->user->name }}
                                </a>
                            @else
                                Utilisateur supprimé
                            @endif
                        </strong>
                        <span style="color: gray; font-size: 0.85em;">
                            • {{ $avis->created_at->diffForHumans() }}
                        </span>
                    </div>
                    <p style="margin-top: 0; color: #333; line-height: 1.5;">
                        {{ $avis->contenu }}
                    </p>
                </div>

            @empty
                <div style="text-align: center; color: gray; padding: 20px; background: #fff; border: 1px dashed #ccc; border-radius: 5px;">
                    <p>Aucun commentaire pour l'instant. Soyez le premier !</p>
                </div>
            @endforelse
        </div>
    </div>

    @auth
        <div style="margin-top: 20px; padding: 15px; border-top: 1px solid #eee;">

            <a href="{{ route('articles.edit', $article->id) }}" style="text-decoration: none;">
                <button style="cursor: pointer; padding: 10px 20px;">Modifier cet article</button>
            </a>

            @if(Auth::id() === $article->user_id)
                <form action="{{ route('articles.destroy', $article->id) }}" method="POST"
                      onsubmit="return confirm('Es-tu sûr de vouloir supprimer définitivement cet article ?');"
                      style="display: inline-block; margin-left: 10px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            style="background-color: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                        Supprimer l'article
                    </button>
                </form>
            @endif
        </div>
    @else
        <p><em>Connectez-vous pour modifier cet article.</em></p>
    @endauth
</div>
</x-layout.app>