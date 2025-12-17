<header class="entete">

    <img src="{{ asset('images/damier.png') }}" alt="Damier">

    <img src="{{ asset('images/logo.png') }}" alt="Logo">

    <nav>
        <a href="{{ route('accueil') }}">Accueil</a>
        <a href="{{ route('articles.index') }}">Articles</a>
        <a href="{{ route('contact') }}">Contact</a>

        @auth
            <a href="/home">Mon Espace</a>

            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background:none; border:none; padding:0; font:inherit; cursor:pointer; text-transform:uppercase; font-weight:700; font-size:14px; letter-spacing:1px; transform:translateY(400%);">
                    Déconnexion
                </button>
            </form>
        @else
            <a href="{{ route('login') }}">Connexion</a>
            <a href="{{ route('register') }}">Inscription</a>
        @endauth
    </nav>

</header>