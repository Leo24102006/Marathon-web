@props(['article'])

<div class="article-card">
<div>
    <a href="{{ route('articles.show', $article) }}">

        <img src="{{ asset($article->image) }}" alt="Image de {{ $article->titre }}" width="200">

        <h3>{{ $article->titre }}</h3>

        <p>
            <strong>Rythme :</strong> {{ $article->rythme->nom ?? 'Non défini' }} <br>
            <strong>Accessibilité :</strong> {{ $article->accessibilite->nom ?? 'Non défini' }} <br>
            <strong>Conclusion :</strong> {{ $article->conclusion->nom ?? 'Non défini' }}
        </p>

        <p>{{ $article->resume }}</p>

        <small>
            Publié le {{ $article->created_at->format('d/m/Y') }}
            par {{ $article->user->name ?? 'Inconnu' }}
            — {{ $article->nb_vues }} vues
        </small>
    </a>
</div>
</div>