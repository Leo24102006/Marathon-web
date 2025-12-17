<x-header />

<x-layout.guest>

    <h2>Connexion</h2>

    <p>
        Pas encore inscrit ?
        <a href="{{ route('register') }}">
            Inscrivez-vous ici
        </a>
    </p>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label>Adresse mail :</label>
            <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="nom@exemple.com"
            >
        </div>

        <div>
            <div>
                <label>Mot de passe :</label>
                <a href="{{ route('password.request') }}">
                    Mot de passe oublié ?
                </a>
            </div>

            <input
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
            >
        </div>

        <div>
            <input
                    id="remember-me"
                    name="remember"
                    type="checkbox"
            >
            <label for="remember-me">
                Rester connecté
            </label>
        </div>

        <button type="submit">
            Se connecter
        </button>

    </form>

</x-layout.guest>
