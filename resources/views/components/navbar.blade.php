<nav>

    <a href="/">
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
        <a href="/">Accueil</a>
        <a href="/about">À propos</a>
        <a href="/contact">Contact</a>
        <a href="/articles">Articles</a>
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