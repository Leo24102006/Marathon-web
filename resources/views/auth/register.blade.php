<x-layout.app title="Inscription">

    <h1>Inscription</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nom</label><br>
            <input type="text" name="name" id="name" required value="{{ old('name') }}">
        </div>
        <br>

        <div>
            <label for="email">Email</label><br>
            <input type="email" name="email" id="email" required value="{{ old('email') }}">
        </div>
        <br>

        <div>
            <label for="password">Mot de passe</label><br>
            <input type="password" name="password" id="password" required>
        </div>
        <br>

        <div>
            <label for="password_confirmation">Confirmer le mot de passe</label><br>
            <input type="password" name="password_confirmation" id="password_confirmation" required>
        </div>
        <br>

        <button type="submit">S'inscrire</button>
    </form>

    <p>
        Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
    </p>

</x-layout.app>