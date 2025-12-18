<x-layout.app>

    <a href="{{ route('accueil') }}">← Retour à l'accueil</a>

    <hr>

    {{-- En-tête avec Titre et Bouton Markdown --}}
    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <h1 style="margin-top: 0;">{{ $article->titre }}</h1>

        {{-- BOUTON DOWNLOAD MARKDOWN --}}
        <a href="{{ route('articles.download', $article->id) }}"
           style="background-color: #6c757d; color: white; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-size: 0.9em; display: flex; align-items: center; gap: 5px;">
            ⬇️ Markdown
        </a>
    </div>

    <div>
        <img src="{{ asset($article->image) }}" alt="Image de {{ $article->titre }}" width="400">
    </div>

    <p>
        <strong>Publié le :</strong> {{ $article->created_at->format('d/m/Y') }} <br>
        <strong>Créé par :</strong> {{ $article->user->name ?? 'Inconnu' }} <br>
        <span style="color: red; font-weight: bold;">{{ $article->nb_vues }} vues</span>
    </p>

    <p>
        <strong>Statut :</strong>
        @if($article->en_ligne)
            Public
        @else
            Privé / Brouillon
        @endif
    </p>

    <hr>

    <h3>Caractéristiques</h3>
    <ul>
        <li><strong>Rythme :</strong> {{ $article->rythme->texte ?? 'Non défini' }}</li>
        <li><strong>Accessibilité :</strong> {{ $article->accessibilite->texte ?? 'Non défini' }}</li>
        <li><strong>Conclusion :</strong> {{ $article->conclusion->texte ?? 'Non défini' }}</li>
    </ul>

    <hr>

    <h3>Résumé</h3>
    <p>
        {{ $article->resume }}
    </p>

    <h3>Contenu</h3>
    <div style="white-space: pre-wrap; border: 1px solid #ccc; padding: 10px;">{{ $article->texte }}</div>

    <br>

    <div style="background-color: #eee; padding: 10px;">
        <strong>Fichier joint (Partition/Audio) :</strong> <br>
        <a href="{{ asset($article->media) }}" target="_blank">
            [Télécharger / Voir le fichier]
        </a>
    </div>

    {{-- BLOC VOTES AJAX --}}
    <div style="margin: 20px 0; padding: 15px; background-color: #f8f9fa; border: 1px solid #ddd; border-radius: 8px; display: inline-block;">

        <div style="display: flex; gap: 15px; align-items: center;">

            {{-- BOUTON J'AIME --}}
            <button onclick="vote({{ $article->id }}, 'like')"
                    id="btn-like"
                    style="border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 1rem;
                    background-color: {{ $article->current_user_vote === 1 ? '#d4edda' : '#e2e6ea' }};
                    color: {{ $article->current_user_vote === 1 ? '#155724' : '#6c757d' }};">
                👍 <span id="count-likes">{{ $article->likes_count }}</span>
            </button>

            {{-- BOUTON JE N'AIME PAS --}}
            <button onclick="vote({{ $article->id }}, 'dislike')"
                    id="btn-dislike"
                    style="border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 1rem;
                    background-color: {{ $article->current_user_vote === 0 ? '#f8d7da' : '#e2e6ea' }};
                    color: {{ $article->current_user_vote === 0 ? '#721c24' : '#6c757d' }};">
                👎 <span id="count-dislikes">{{ $article->dislikes_count }}</span>
            </button>

        </div>

        @guest
            <p style="font-size: 0.8em; color: gray; margin-top: 8px; margin-bottom: 0;">
                <a href="{{ route('login') }}" style="color: blue;">Connectez-vous</a> pour voter.
            </p>
        @endguest
    </div>

    <script>
        function vote(articleId, type) {
            let url = `/articles/${articleId}/${type}`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
                .then(response => {
                    if (response.ok) {
                        return response.json();
                    }
                    if (response.status === 401) {
                        window.location.href = "{{ route('login') }}";
                    }
                })
                .then(data => {

                    document.getElementById('count-likes').innerText = data.likes;
                    document.getElementById('count-dislikes').innerText = data.dislikes;

                    const btnLike = document.getElementById('btn-like');
                    const btnDislike = document.getElementById('btn-dislike');

                    btnLike.style.backgroundColor = '#e2e6ea';
                    btnLike.style.color = '#6c757d';
                    btnDislike.style.backgroundColor = '#e2e6ea';
                    btnDislike.style.color = '#6c757d';

                    if (data.status === 1) {
                        btnLike.style.backgroundColor = '#d4edda';
                        btnLike.style.color = '#155724';
                    } else if (data.status === 0) {
                        btnDislike.style.backgroundColor = '#f8d7da';
                        btnDislike.style.color = '#721c24';
                    }
                })
                .catch(error => console.error('Erreur:', error));
        }
    </script>
    <hr style="margin-top: 40px; border-top: 2px solid #eee;">

    {{-- SECTION COMMENTAIRES --}}
    <div style="margin-top: 30px;">

        <h2>Discussion ({{ $article->avis->count() }})</h2>

        {{-- 1. FORMULAIRE D'AJOUT (Visible seulement si connecté) --}}
        <div style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #ddd;">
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
        <div class="liste-avis">
            @forelse($article->avis->sortByDesc('created_at') as $avis)

                <div style="border-bottom: 1px solid #eee; padding: 15px 0;">
                    <div style="margin-bottom: 5px; display: flex; align-items: center; gap: 10px;">
                        <strong style="font-size: 1.1em;">
                            {{ $avis->user->name ?? 'Utilisateur supprimé' }}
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
        <div style="margin-top: 20px; padding: 15px;">
            <a href="{{ route('articles.edit', $article->id) }}">
                <button>Modifier cet article</button>
            </a>
        </div>
    @else
        <p><em>Connectez-vous pour modifier cet article.</em></p>
    @endauth

</x-layout.app>