<x-layout.app title="Accueil">

    {{-- PARTIE 1 : LE HEADER VISUEL (Vidéo + Textes) --}}
    <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

    {{-- J'ai ajouté asset() pour être sûr que la vidéo charge bien --}}
    <video autoplay muted loop playsinline class="video-bg">
        <source src="{{ asset('videos/danse.mp4') }}" type="video/mp4">
        Ton navigateur ne supporte pas la vidéo.
    </video>

    <div style="text-align: center; margin-bottom: 40px;">
        <p class="grandtitre1">"SKA MAKES YOU DANCE,</p>
        <p class="grandtitre2">BUT IT ALSO MAKES YOU THINK."</p>
        <p class="grandtitre3">"SKA MAKES YOU DANCE,</p>
        <p class="grandtitre4">BUT IT ALSO MAKES YOU THINK."</p>
        <p class="grandtitre5">NEVILLE STAPLE, THE SPECIALS</p>
        <p class="grandtitre6">NEVILLE STAPLE, THE SPECIALS</p>
    </div>

    <hr>

    {{-- PARTIE 2 : LE FORMULAIRE DE FILTRES (Méthode GET) --}}
    <form action="{{ route('accueil') }}" method="GET"
          style="display: flex; gap: 10px; align-items: flex-end; margin-bottom: 20px; padding: 15px; background: #f9f9f9; border-radius: 8px;">

        {{-- 1. Genre --}}
        <div>
            <label style="font-weight: bold;">Filtrer par :</label><br>
            <select name="rythme_id" onchange="this.form.submit()">
                <option value="">-- Tous les genres --</option>
                @foreach($rythmes as $r)
                    <option value="{{ $r->id }}" {{ request('rythme_id') == $r->id ? 'selected' : '' }}>
                        {{ $r->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- 2. Accessibilité --}}
        <div>
            <select name="accessibilite_id" onchange="this.form.submit()">
                <option value="">-- Accessibilité --</option>
                @foreach($accessibilites as $a)
                    <option value="{{ $a->id }}" {{ request('accessibilite_id') == $a->id ? 'selected' : '' }}>
                        {{ $a->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- 3. Avis --}}
        <div>
            <select name="conclusion_id" onchange="this.form.submit()">
                <option value="">-- Avis --</option>
                @foreach($conclusions as $c)
                    <option value="{{ $c->id }}" {{ request('conclusion_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Bouton Reset --}}
        <div>
            <a href="{{ route('accueil') }}" style="color: red; text-decoration: none; font-weight: bold;">
                ✕ Réinitialiser
            </a>
        </div>
    </form>

    <h2 style="margin-bottom: 20px;">Les plus récents</h2>

    {{-- PARTIE 3 : LA GRILLE DES ARTICLES --}}
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">

        @forelse($articles as $article)

            <div style="border: 1px solid #ddd; padding: 15px; background: white; border-radius: 5px;">

                {{-- Image --}}
                <div style="height: 200px; overflow: hidden; margin-bottom: 10px;">
                    <img src="{{ $article->image ? asset($article->image) : 'https://via.placeholder.com/400x200' }}"
                         alt="{{ $article->titre }}"
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>

                {{-- Titre --}}
                <h3 style="margin-top: 0;">
                    <a href="{{ route('articles.show', $article->id) }}" style="text-decoration: none; color: black;">
                        {{ $article->titre }}
                    </a>
                </h3>

                {{-- Résumé --}}
                <p style="color: #666; font-size: 0.9em;">
                    {{ Str::limit($article->resume, 100) }}
                </p>

                {{-- Auteur --}}
                <p style="font-size: 0.8em; color: #888;">
                    Par {{ $article->user->name ?? 'Inconnu' }}
                </p>

                {{-- Bouton --}}
                <a href="{{ route('articles.show', $article->id) }}"
                   style="display: inline-block; background: black; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px;">
                    Lire la suite
                </a>

            </div>

        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 20px;">
                <p>Aucun article ne correspond à votre recherche.</p>
            </div>
        @endforelse

    </div>

</x-layout.app>