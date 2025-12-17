<h1>Liste des articles</h1>

<a href="{{ route('articles.create') }}">Créer un nouvel article</a>

<br><br>

@foreach($articles as $article)
    <div style="border: 1px solid #ccc; margin: 10px; padding: 10px;">
        <h2>{{ $article->titre }}</h2>
        <p>{{ $article->resume }}</p>
        <a href="{{ route('articles.show', $article->id) }}">Lire la suite</a>
    </div>
@endforeach