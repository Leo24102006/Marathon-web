<x-layout.app :title="'Profil de ' . $user->name">

    <div>
        <div>
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar de {{ $user->name }}" width="150">
            @else
                <div style="border: 1px solid black; width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                    <h1>{{ substr($user->name, 0, 1) }}</h1>
                </div>
            @endif
        </div>

        <div>
            <h1>{{ $user->name }}</h1>
            <p>Membre depuis {{ $user->created_at->format('Y') }}</p>

            <ul>
                <li><strong>{{ $user->suiveurs->count() }}</strong> Abonnés</li>
                <li><strong>{{ $user->suivis->count() }}</strong> Abonnements</li>
            </ul>
        </div>

        @auth
            @if(Auth::id() !== $user->id)
                <br>
                <form action="{{ route('users.follow', $user) }}" method="POST">
                    @csrf

                    @if(Auth::user()->suivis->contains($user->id))
                        <button type="submit">
                            Ne plus suivre
                        </button>
                    @else
                        <button type="submit">
                            Suivre
                        </button>
                    @endif
                </form>
            @endif
        @endauth
    </div>

    <hr>

    <div>
        <h2>Articles écrits par {{ $user->name }}</h2>

        @forelse($user->mesArticles as $article)
            <div style="margin-bottom: 20px;">
                <x-article-card :article="$article" />
            </div>
        @empty
            <p>Cet utilisateur n'a pas encore publié d'article.</p>
        @endforelse
    </div>

    <hr>

    <div>
        <h2>Ce qu'il aime (Coups de cœur)</h2>

        @forelse($user->likes as $likedArticle)
            <div style="margin-bottom: 20px;">
                <x-article-card :article="$likedArticle" />
            </div>
        @empty
            <p>Cet utilisateur n'a pas encore aimé d'article.</p>
        @endforelse
    </div>

</x-layout.app>