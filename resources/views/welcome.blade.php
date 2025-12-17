<x-layout.app title="Accueil">

    <div>
        <label>Filtrer par :</label>

        <select onchange="window.location.href=this.value">
            <option value="{{ route('accueil') }}">-- Tous les genres --</option>
            @foreach($rythmes as $r)
                <option value="{{ route('articles.rythme', $r->id) }}">
                    {{ $r->texte }} </option>
            @endforeach
        </select>

        <select onchange="window.location.href=this.value">
            <option value="{{ route('accueil') }}">-- Accessibilité --</option>
            @foreach($accessibilites as $a)
                <option value="{{ route('articles.accessibilite', $a->id) }}">
                    {{ $a->texte }} </option>
            @endforeach
        </select>

        <select onchange="window.location.href=this.value">
            <option value="{{ route('accueil') }}">-- Avis --</option>
            @foreach($conclusions as $c)
                <option value="{{ route('articles.conclusion', $c->id) }}">
                    {{ $c->texte }} </option>
            @endforeach
        </select>

        <a href="{{ route('accueil') }}">Réinitialiser</a>
    </div>

    <hr>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">

        @forelse($articles as $article)

            <div style="border: 1px solid black; padding: 10px;">

                @if($article->image)
                    <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" style="width: 100%; height: auto;">
                @else
                    <p><em>(Pas d'image)</em></p>
                @endif

                <h3>
                    <a href="{{ route('articles.show', $article) }}">
                        {{ $article->titre }}
                    </a>
                </h3>

                <p>
                    Genre : {{ $article->rythme->nom ?? '?' }} <br>
                    Date : {{ $article->created_at->format('d/m/Y') }}
                </p>

                <p>
                    {{ Str::limit($article->resume, 100) }}
                </p>

                <p>
                    <small>
                        Par
                        @if($article->user)
                            <a href="{{ route('users.show', $article->user) }}">
                                {{ $article->user->name }}
                            </a>
                        @else
                            Inconnu
                        @endif
                    </small>
                    <br><br>
                    <a href="{{ route('articles.show', $article) }}">Lire la suite</a>
                </p>

            </div>

        @empty
            <p>Aucun article ne correspond à votre recherche.</p>
        @endforelse
    </div>

</x-layout.app>