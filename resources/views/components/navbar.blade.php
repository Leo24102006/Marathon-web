<header class="entete">

    <img src="{{ asset('images/damier.png') }}" alt="Damier">

    <img src="{{ asset('images/logo.png') }}" alt="Logo" >

    <nav>
        <a href="{{ route('accueil') }}">Accueil</a>
        <a href="{{ route('articles.index') }}">Articles</a>
        <a href="{{ route('users.index') }}">Communauté</a>
        <a href="{{ route('contact') }}">Contact</a>

        @auth
            <a href="/home">Mon Espace</a>

            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="btn-logout">
                    Se déconnecter
                </button>
            </form>
        @else
            <a href="{{ route('login') }}">Connexion</a>
            <a href="{{ route('register') }}">Inscription</a>
        @endauth
    </nav>

</header>