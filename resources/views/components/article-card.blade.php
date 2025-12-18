@props(['article'])

<div class="article-card">

    <div class="article-badge-container">
        @if($article->en_ligne)
            <span class="bg-green-600 text-white text-xs font-bold px-2 py-1 rounded shadow">
                PUBLIÉ
            </span>
        @else
            <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded shadow">
                BROUILLON
            </span>
        @endif
    </div>
    <a href="{{ route('articles.show', $article) }}">

        <img src="{{ asset($article->image) }}" alt="Image de {{ $article->titre }}" width="200">

        <h3>{{ $article->titre }}</h3>
    </a>

        <ul>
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