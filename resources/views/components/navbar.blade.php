<nav>

    <a href="{{ route('accueil') }}">
        <div>
            <img
                    src="{{ asset('/images/LenSymphony.png') }}"
                    alt="Ska"
                    width="50"
            >
        </div>
        <span>Ska</span>
    </a>

    <div>
        <a href="{{ route('accueil') }}">Accueil</a>
        <a href="/about">À propos</a>
        <a href="{{ route('contact') }}">Contact</a>
    </div>

    <div>
        @auth
            <span>Bonjour, </span>

            <a href="{{ route('profil.index') }}">
                {{ Auth::user()->name }}
            </a>

        @else
            <a href="{{ route('login') }}">
                Se connecter
            </a>

            <a href="{{ route('register') }}">
                S'inscrire
            </a>
        @endauth
    </div>

</nav>