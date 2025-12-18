
<x-layout.app title="Bibliothèque">
    <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

    <div class="blanc"></div>

    {{-- HEADER --}}
    <div class="page-header">

        <div>
            @auth
                <a href="{{ route('articles.create') }}" class="btn-add">
                    + Ajouter un article
                </a>
            @else
                <a href="{{ route('login') }}" class="login-link">
                    Connecte-toi pour ajouter un article
                </a>
            @endauth
        </div>
    </div>

    {{-- FILTRES --}}
    <form action="{{ route('articles.index') }}" method="GET" class="filters">

        <select name="rythme_id" onchange="this.form.submit()">
            <option value="">-- Tous les genres --</option>
            @foreach($rythmes as $r)
                <option value="{{ $r->id }}" {{ request('rythme_id') == $r->id ? 'selected' : '' }}>
                    {{ $r->texte }}
                </option>
            @endforeach
        </select>

        <select name="accessibilite_id" onchange="this.form.submit()">
            <option value="">-- Accessibilité --</option>
            @foreach($accessibilites as $a)
                <option value="{{ $a->id }}" {{ request('accessibilite_id') == $a->id ? 'selected' : '' }}>
                    {{ $a->texte }}
                </option>
            @endforeach
        </select>

        <select name="conclusion_id" onchange="this.form.submit()">
            <option value="">-- Avis --</option>
            @foreach($conclusions as $c)
                <option value="{{ $c->id }}" {{ request('conclusion_id') == $c->id ? 'selected' : '' }}>
                    {{ $c->texte }}
                </option>
            @endforeach
        </select>

        <a href="{{ route('articles.index') }}" class="reset-link">
            ✕ Réinitialiser
        </a>
    </form>

<<<<<<< HEAD
=======
    
>>>>>>> 5a52150bdbeef51d93f96abf391e2c804e6f8849

    {{-- GRILLE DES ARTICLES --}}
    <div class="articles-grid">
        @forelse($articles as $article)
            <div class="article-card">

                <div class="article-image">
                    <img src="{{ $article->image ? asset($article->image) : 'https://via.placeholder.com/400x200' }}">
                </div>

                <h3 class="article-title">
                    <a href="{{ route('articles.show', $article->id) }}">
                        {{ $article->titre }}
                    </a>
                </h3>

                <p class="article-resume">
                    {{ Str::limit($article->resume, 60) }}
                </p>

                <a href="{{ route('articles.show', $article->id) }}" class="read-more">
                    Lire la suite
                </a>
            </div>
        @empty
            <div class="no-articles">
                <p>Aucun article trouvé.</p>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    <div class="pagination-wrapper">
        {{ $articles->links() }}
    </div>
</x-layout.app>
