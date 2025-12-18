<x-layout.app title="Accueil">

    {{-- PARTIE 1 : LE HEADER VISUEL (Vidéo + Textes) --}}
    <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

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
    <form action="{{ route('accueil') }}" method="GET"
          style="display: flex; gap: 10px; align-items: flex-end; margin-bottom: 20px; padding: 15px; background: #f9f9f9; border-radius: 8px;">

        <div>
            <select name="rythme_id" onchange="this.form.submit()">
                <option value="">-- Tous les rythmes --</option>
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

            <div style="border: 1px solid black; padding: 10px;">

                @if($article->image)
                    <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" style="width: 100%;">
                @endif

                <h3>
                    <a href="{{ route('articles.show', $article) }}">
                        {{ $article->titre }}
                    </a>
                </h3>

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
                </p>

                <a href="{{ route('articles.show', $article) }}">Lire la suite</a>

            </div>

        @empty
            <p>Aucun article ne correspond à votre recherche.</p>
        @endforelse

    </div>

</x-layout.app>