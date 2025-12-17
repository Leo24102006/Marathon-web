<x-layout.app>

    <a href="{{ route('accueil') }}">← Retour à l'accueil</a>

    <hr>

    <h1>{{ $article->titre }}</h1>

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
        {{-- On utilise ->texte au lieu de ->nom car c'est le nom de la colonne dans vos migrations --}}

        <li>
            <strong>Rythme :</strong>
            {{ $article->rythme->texte ?? 'Non défini' }}
        </li>

        <li>
            <strong>Accessibilité :</strong>
            {{ $article->accessibilite->texte ?? 'Non défini' }}
        </li>

        <li>
            <strong>Conclusion :</strong>
            {{ $article->conclusion->texte ?? 'Non défini' }}
        </li>
    </ul>
    <hr>

    <h3>Résumé</h3>
    <p>
        {{ $article->resume }}
    </p>

    <h3>Contenu</h3>
    {{-- 'white-space: pre-wrap' garde les sauts de ligne que l'utilisateur a écrits --}}
    <div style="white-space: pre-wrap; border: 1px solid #ccc; padding: 10px;">{{ $article->texte }}</div>

    <br>

    <div style="background-color: #eee; padding: 10px;">
        <strong>Fichier joint (Partition/Audio) :</strong> <br>
        <a href="{{ asset($article->media) }}" target="_blank">
            [Télécharger / Voir le fichier]
        </a>
    </div>

    <hr>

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