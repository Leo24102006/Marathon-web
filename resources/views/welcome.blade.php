<<<<<<< HEAD

<x-layout.app >
<link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">
<video autoplay muted loop playsinline class="video-bg">
  <source src="videos/danse.mp4" type="video/mp4">
  Ton navigateur ne supporte pas la vidéo.
</video>

<p class="grandtitre1">"SKA MAKES YOU DANCE,</p>
<p class="grandtitre2">BUT IT ALSO MAKES YOU THINK."</p>
<p class="grandtitre3">"SKA MAKES YOU DANCE,</p>
<p class="grandtitre4">BUT IT ALSO MAKES YOU THINK."</p>
<p class="grandtitre5">NEVILLE STAPLE, THE SPECIALS</p>
<p class="grandtitre6">NEVILLE STAPLE, THE SPECIALS</p>
<img class="homme_gauche_mi_banniere" src="images/homme_gauche.png" alt="Homme dansant à gauche">

    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px;">

=======
<x-layout.app title="Accueil">

    {{-- PARTIE 1 : LE HEADER VISUEL (Vidéo + Textes) --}}
    <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">
>>>>>>> d06ece930ddc9e40f573f8a29aef49b70fdb359d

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

<<<<<<< HEAD
    

    <div class="carousel">
    <div class="group">
        @foreach($articles as $article)
            <div class="carousel-item">
                @if($article->image)
                    <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
                @endif
=======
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
>>>>>>> d06ece930ddc9e40f573f8a29aef49b70fdb359d

                {{-- Titre --}}
                <h3 style="margin-top: 0;">
                    <a href="{{ route('articles.show', $article->id) }}" style="text-decoration: none; color: black;">
                        {{ $article->titre }}
                    </a>
                </h3>

<<<<<<< HEAD
                <p>{{ Str::limit($article->resume, 100) }}</p>
=======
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
>>>>>>> d06ece930ddc9e40f573f8a29aef49b70fdb359d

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
            </div>
<<<<<<< HEAD
        @endforeach
=======

        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 20px;">
                <p>Aucun article pour le moment.</p>
            </div>
        @endforelse

>>>>>>> d06ece930ddc9e40f573f8a29aef49b70fdb359d
    </div>
    

</div>
    <img class="damier_transition" src="images/damier.png">
    <img class="homme_gauche_fin" src="images/homme_gauche.png" alt="Homme dansant à gauche">
    <img class="homme_droit_fin" src="images/homme_droit.png" alt="Homme dansant à gauche">


</div>

</x-layout.app>

