@props(['article'])

<div class="article-card">
<div>
    <a href="{{ route('articles.show', $article) }}">
        <img src="{{ asset($article->image) }}" alt="Image de {{ $article->titre }}" width="200">
        <h3>{{ $article->titre }}</h3>
    </a>

    <p>
        <strong>Rythme :</strong> {{ $article->rythme->nom ?? 'Non défini' }} <br>
        <strong>Accessibilité :</strong> {{ $article->accessibilite->nom ?? 'Non défini' }} <br>
        <strong>Conclusion :</strong> {{ $article->conclusion->nom ?? 'Non défini' }}
    </p>

    <p><strong>Résumé :</strong> {{ $article->resume }}</p>

    <small>
        Publié le {{ $article->created_at->format('d/m/Y') }}
        par

        @if($article->user)
            <a href="{{ route('users.show', $article->user) }}">
                {{ $article->user->name }}
            </a>
        @else
            Inconnu
        @endif

        — {{ $article->nb_vues }} vues
    </small>
</div>
</div>