<header class="entete">

    <div class="logo-container">
        <img src="{{ asset('images/damier.png') }}" alt="Damier" class="img-damier">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-logo">
    </div>

    <nav class="navbar-menu">
        <a href="{{ route('accueil') }}">Home</a>
        <a href="{{ route('articles.index') }}">Articles</a>
        <a href="{{ route('users.index') }}">Communauté</a>
        <a href="{{ route('contact') }}">Contact</a>

        @auth
            <a href="/home">Profil</a>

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