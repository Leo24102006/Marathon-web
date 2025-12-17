<x-layout.app :title="$article->titre">

    <div>
        <a href="{{ route('articles.index') }}">← Retour à la liste</a>
    </div>

    <hr>

    <div>
        <h1>{{ $article->titre }}</h1>

        @if($article->image)
            <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" style="max-width: 100%; height: auto;">
        @endif

        <p>
            <em>
                Publié le {{ $article->created_at->format('d/m/Y') }}
                par
                @if($article->user)
                    <a href="{{ route('users.show', $article->user) }}">
                        {{ $article->user->name }}
                    </a>
                @else
                    Inconnu
                @endif
            </em>
            <br>
            <span>Nombre de vues : {{ $article->nb_vues }}</span>
        </p>
    </div>

    <hr>

    <div >
        <h3>Informations</h3>
        <ul>
            <li><strong>Rythme :</strong> {{ $article->rythme->nom ?? 'Non défini' }}</li>
            <li><strong>Accessibilité :</strong> {{ $article->accessibilite->nom ?? 'Non défini' }}</li>
            <li><strong>Conclusion :</strong> {{ $article->conclusion->nom ?? 'Non défini' }}</li>
        </ul>
    </div>

    <br>

    <div>
        <h3>Résumé</h3>
        <p>{{ $article->resume }}</p>

        <h3>Contenu</h3>
        <div style="line-height: 1.6;">
            {!! nl2br(e($article->contenu)) !!}
        </div>
    </div>

    <hr>

    <div>
        <h4>Commentaires</h4>
        <p><em>(Zone de commentaires à implémenter)</em></p>
    </div>

</x-layout.app>