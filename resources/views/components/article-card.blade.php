@props(['article'])

<div class="article-card">
    <h3>
        <a href="{{ route('articles.show', $article) }}">
            {{ $article->titre }}
        </a>
    </h3>

    <p>
        @if($article->rythme)
            <a href="{{ route('articles.rythme', $article->rythme) }}" style="color: blue; text-decoration: underline;">
                {{ $article->rythme->nom }}
            </a>
        @else
            Inconnu
        @endif
    </p>

    <p>{{ $article->resume }}</p>

    <small>
        Publié le {{ $article->created_at->format('d/m/Y') }}
        par {{ $article->user->name ?? 'Inconnu' }}
        — {{ $article->nb_vues }} vues
    </small>
</div>
<hr>