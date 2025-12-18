<x-layout.app title="Communauté">
    <div class="blanc"></div>

    <div class="community-wrapper">
        <header class="community-header">
            <h1>Membres de la <span class="highlight">Communauté</span></h1>
            <p>Découvrez les contributeurs</p>
        </header>

        <section class="filters-section">
            <form action="{{ route('users.index') }}" method="GET" class="search-bar">
                <div class="input-wrapper">
                    <input type="text" name="search" placeholder="Rechercher un pseudo..." value="{{ request('search') }}">
                    <button type="submit" class="btn-arrow"> → </button>                </div>

                <div class="select-wrapper">
                    <select name="rythme_id" onchange="this.form.submit()">
                        <option value="">Tous les genres</option>
                        @foreach($rythmes as $r)
                        <option value="{{ $r->id }}" {{ request('rythme_id') == $r->id ? 'selected' : '' }}>{{ $r->texte }}</option>
                        @endforeach
                    </select>
                </div>

                <a href="{{ route('users.index') }}" class="btn-reset">Réinitialiser</a>
            </form>
        </section>

        {{-- Grille des utilisateurs --}}
        <div class="users-list">
            @forelse($users as $user)
            <a href="{{ route('users.show', $user->id) }}" class="user-card">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div class="user-details">
                        <span class="username">{{ $user->name }}</span>
                        <span class="user-date">Membre depuis {{ $user->created_at->format('M Y') }}</span>
                    </div>
                </div>

                <div class="user-stats">
                    <div class="stat">
                        <span class="value">{{ $user->articles_count }}</span>
                        <span class="label">Articles</span>
                    </div>
                    <div class="stat">
                        <span class="value likes">👍 {{ $user->total_likes }}</span>
                        <span class="label">Reçus</span>
                        <span class="dislikes">👎 {{ $user->total_dislikes }}</span>

                    </div>
                    <div class="stat">
                        <span class="value comments">💬 {{ $user->commentaires_count }}</span>
                        <span class="label">Avis</span>
                    </div>
                </div>
            </a>
            @empty
            <div class="empty-state">
                <p>Aucun mélomane ne correspond à votre recherche.</p>
            </div>
            @endforelse
        </div>
    </div>
</x-layout.app>