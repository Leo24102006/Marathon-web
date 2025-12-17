<x-layout.app title="Mon Profil">

    <h1>Profil de {{ $user->name }}</h1>

    @if($user->avatar)
        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar de {{ $user->name }}" width="150" style="border-radius: 50%;">
    @else
        <p><em>Aucun avatar défini</em></p>
    @endif

    <p>Email : {{ $user->email }}</p>
    <p>Inscrit le : {{ $user->created_at->format('d/m/Y') }}</p>

    <p>
        <a href="{{ route('profil.edit') }}">Modifier mon profil (Nom, Avatar...)</a>
    </p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Se déconnecter</button>
    </form>

    <hr>

    <h2>Mes Statistiques</h2>
    <ul>
        <li>Articles publiés : {{ $user->mesArticles->count() }}</li>
        <li>J'aime donnés : {{ $user->likes->count() }}</li>
        <li>Abonnements (je suis) : {{ $user->suivis->count() }}</li>
        <li>Abonnés (ils me suivent) : {{ $user->suiveurs->count() }}</li>
    </ul>

    <hr>

    <h2>Mes Articles</h2>

    @if($user->mesArticles->count() > 0)
        <table border="1" cellpadding="5">
            <thead>
            <tr>
                <th>Titre</th>
                <th>État</th>
                <th>Vues</th>
                <th>Date de création</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($user->mesArticles as $article)
                <tr>
                    <td>{{ $article->titre }}</td>
                    <td>
                        @if($article->en_ligne)
                            En ligne
                        @else
                            Brouillon
                        @endif
                    </td>
                    <td>{{ $article->nb_vues }}</td>
                    <td>{{ $article->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('articles.show', $article->id) }}">Voir l'article</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <p>Vous n'avez écrit aucun article pour le moment.</p>
    @endif

</x-layout.app>