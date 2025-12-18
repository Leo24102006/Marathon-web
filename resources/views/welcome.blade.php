<x-layout.app title="Accueil">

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
{{--
    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px;">


        <label>Filtrer par :</label>

        <select onchange="window.location.href=this.value">
            <option value="{{ route('accueil') }}">-- Tous les rythmes --</option>
            @foreach($rythmes as $r)
                <option value="{{ route('articles.rythme', $r->id) }}">
                    {{ $r->texte }}
                </option>
            @endforeach
        </select>

        <select onchange="window.location.href=this.value">
            <option value="{{ route('accueil') }}">-- Accessibilité --</option>
            @foreach($accessibilites as $a)
                <option value="{{ route('articles.accessibilite', $a->id) }}">
                    {{ $a->texte }}
                </option>
            @endforeach
        </select>

        <select onchange="window.location.href=this.value">
            <option value="{{ route('accueil') }}">-- Avis --</option>
            @foreach($conclusions as $c)
                <option value="{{ route('articles.conclusion', $c->id) }}">
                    {{ $c->texte }}
                </option>
            @endforeach
        </select>

        <a href="{{ route('accueil') }}">Réinitialiser</a>
    </div>

    <hr>

--}}

    <div class="carousel">
    <div class="group">
        @foreach($articles as $article)
            <div class="carousel-item">
                @if($article->image)
                    <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
                @endif

                <h3>
                    <a href="{{ route('articles.show', $article) }}">
                        {{ $article->titre }}
                    </a>
                </h3>

                <p>{{ Str::limit($article->resume, 100) }}</p>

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
        @endforeach
    </div>


</div>
    <div class = "ss_damier">
    <img class="damier_transition" src="images/damier.png">
        <div class = "assemblage_perso">
            <img class="homme_gauche_fin" src="images/homme_droite.gif" alt="Homme dansant à gauche">
            <img class="homme_droit_fin" src="images/hommegauche.gif" alt="Homme dansant à gauche">
        </div>
    </div>
</div>


<div class="archive">
    <img class="damier_transition" src="images/galeriearchive.png">
</div> 


<div class="pres-archive">
   <h3> Découvrez ARCHIVE, notre nouvelle série d'interview sur le ska !</h3>
</div>


    <div class="interview">
        <a href="{{ route('interview.show') }}">
            <img src="{{ asset('images/minia.png') }}" alt="Interview">
            <p>L'INTERVIEW</p>
        </a>
    </div>

</x-layout.app>