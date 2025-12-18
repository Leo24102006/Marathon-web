<x-layout.app title="Bibliothèque">

    {{-- 1. EN-TÊTE : Titre + BOUTON AJOUTER --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Bibliothèque complète</h1>

        <div>
            @auth
                {{-- Visible seulement si connecté --}}
                <a href="{{ route('articles.create') }}"
                   style="background-color: black; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                    + Ajouter un article
                </a>
            @else
                {{-- Lien de connexion si déconnecté --}}
                <a href="{{ route('login') }}" style="color: blue; text-decoration: underline; font-size: 0.9em;">
                    Connecte-toi pour ajouter un article
                </a>
            @endauth
        </div>
    </div>

    {{-- 2. FILTRES DE RECHERCHE (Remis ici) --}}
    <form action="{{ route('articles.index') }}" method="GET"
          style="display: flex; gap: 10px; margin-bottom: 20px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; align-items: center; flex-wrap: wrap;">

        {{-- Filtre Genre --}}
        <select name="rythme_id" onchange="this.form.submit()" style="padding: 5px;">
            <option value="">-- Tous les genres --</option>
            @foreach($rythmes as $r)
                <option value="{{ $r->id }}" {{ request('rythme_id') == $r->id ? 'selected' : '' }}>
                    {{ $r->texte }}
                </option>
            @endforeach
        </select>

        {{-- Filtre Accessibilité --}}
        <select name="accessibilite_id" onchange="this.form.submit()" style="padding: 5px;">
            <option value="">-- Accessibilité --</option>
            @foreach($accessibilites as $a)
                <option value="{{ $a->id }}" {{ request('accessibilite_id') == $a->id ? 'selected' : '' }}>
                    {{ $a->texte }}
                </option>
            @endforeach
        </select>

        {{-- Filtre Avis --}}
        <select name="conclusion_id" onchange="this.form.submit()" style="padding: 5px;">
            <option value="">-- Avis --</option>
            @foreach($conclusions as $c)
                <option value="{{ $c->id }}" {{ request('conclusion_id') == $c->id ? 'selected' : '' }}>
                    {{ $c->texte }}
                </option>
            @endforeach
        </select>

        {{-- Bouton Reset --}}
        <a href="{{ route('articles.index') }}" style="color: #d9534f; margin-left: auto; text-decoration: none; font-weight: bold;">
            ✕ Réinitialiser
        </a>
    </form>

    <hr>

    {{-- 3. GRILLE DES ARTICLES --}}
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
        @forelse($articles as $article)
            <div style="border: 1px solid #ddd; padding: 15px; background: white; border-radius: 5px;">

                {{-- Image --}}
                <div style="height: 150px; overflow: hidden; margin-bottom: 10px;">
                    <img src="{{ $article->image ? asset($article->image) : 'https://via.placeholder.com/400x200' }}"
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>

                {{-- Titre --}}
                <h3 style="margin-top: 0; font-size: 1.2em;">
                    <a href="{{ route('articles.show', $article->id) }}" style="text-decoration: none; color: black;">
                        {{ $article->titre }}
                    </a>
                </h3>

                {{-- Résumé court --}}
                <p style="color: #666; font-size: 0.9em;">
                    {{ Str::limit($article->resume, 60) }}
                </p>

                {{-- Lien --}}
                <a href="{{ route('articles.show', $article->id) }}" style="color: blue; text-decoration: underline;">
                    Lire la suite
                </a>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 20px;">
                <p>Aucun article trouvé.</p>
            </div>
        @endforelse
    </div>

    {{-- 4. PAGINATION --}}
    <div style="margin-top: 30px;">
        {{ $articles->links() }}
    </div>

</x-layout.app>
