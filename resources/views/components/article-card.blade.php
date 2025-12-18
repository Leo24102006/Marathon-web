@props(['article'])

<div class="article-card">
<div>
    <div>
        <div class="absolute bottom-3 left-4">
                <span class="bg-black/40 backdrop-blur border border-purple-500/30 text-xs px-2 py-1 rounded text-purple-200 uppercase tracking-wider">
                    {{ $rythmes->enligne }}
                </span>
        </div>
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
</div>