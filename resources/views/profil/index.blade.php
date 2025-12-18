<x-layout.app title="Mon Profil">
         <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

<div class="blanc"></div>
    <div class="profil-container">
        <h1 class="profil-title">Profil de {{ $user->name }}</h1>

        <div class="profil-header">
            <div class="profil-content">
                <div class="profil-info">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar de {{ $user->name }}" class="profil-avatar" width="150">
                    @else
                        <p><em>Aucun avatar défini</em></p>
                    @endif
                </div>

                <div class="profil-details">
                    <p class="profil-email"><strong>Email :</strong> {{ $user->email }}</p>
                    <p class="profil-date"><strong>Inscrit le :</strong> {{ $user->created_at->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="profil-actions">
                <p>
                    <a href="{{ route('profil.edit') }}" class="profil-edit-link">Modifier mon profil (Nom, Avatar...)</a>
                </p>

                <form action="{{ route('logout') }}" method="POST" class="profil-logout-form">
                    @csrf
                    <button type="submit" class="profil-logout-btn">Se déconnecter</button>
                </form>
            </div>
        </div>

        <hr class="profil-separator">

        <h2 class="profil-section-title">Mes Statistiques</h2>
        <ul class="profil-stats">
            <li class="stat-item">Articles publiés : {{ $user->mesArticles->count() }}</li>
            <li class="stat-item">Likes: {{ $user->likes->count() }}</li>
            <li class="stat-item">Abonnements : {{ $user->suivis->count() }}</li>
            <li class="stat-item">Abonnés : {{ $user->suiveurs->count() }}</li>
        </ul>

        <hr class="profil-separator">

        <h2 class="profil-section-title">Mes Articles</h2>

        @if($user->mesArticles->count() > 0)
            <div class="profil-articles-table">
                <table>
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
            </div>
        @else
            <p class="profil-no-articles">Vous n'avez écrit aucun article pour le moment.</p>
        @endif
    </div>

</x-layout.app>