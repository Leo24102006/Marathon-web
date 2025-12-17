<a href="{{ route('articles.index') }}">Retour à la liste</a>

<h1>{{ $article->titre }}</h1>

<p style="color: red; font-weight: bold;">
    Nombre de vues : {{ $article->nb_vues }}
</p>