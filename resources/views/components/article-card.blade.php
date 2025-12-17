@props(['article'])

<div>
    <a href="{{ route('articles.show', $article) }}">
        <h3>{{ $article->titre }}</h3>

        <p>Genre : {{ $article->rythme->nom ?? 'Inconnu' }}</p>

        <p>{{ $article->resume }}</p>

        <small>
            Publié le {{ $article->created_at->format('d/m/Y') }}
            par {{ $article->user->name ?? 'Inconnu' }}
            — {{ $article->nb_vues }} vues
        </small>
    </a>
</div>
<hr>