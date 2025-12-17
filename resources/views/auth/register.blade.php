<x-header />

<x-layout.guest>

    <h2>Inscription</h2>

    <p>
        Déjà un compte ?
        <a href="{{ route('login') }}">
            Connectez-vous ici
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

    <form method="POST" action="/register">
        @csrf

        <div>
            <label>Nom d'utilisateur :</label>
            <input
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    placeholder="Votre pseudo"
            >
            @error('username')
            <span>{{ $message }}</span>
            @enderror
        </div>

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
            <label>Mot de passe :</label>
            <input
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
            >
        </div>

        <div>
            <label>Confirmez le mot de passe :</label>
            <input
                    type="password"
                    name="password_confirmation"
                    required
                    placeholder="••••••••"
            >
        </div>

        <button type="submit">
            S’inscrire
        </button>

    </form>

</x-layout.guest>
