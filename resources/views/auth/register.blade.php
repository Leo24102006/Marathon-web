<x-layout.app title="Inscription">
    <div class="blanc"></div>
         <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

    
    <div class="formulaire-contact">
    <h1>Inscription</h1>
    <p>
            Bienvenue dans notre page d'inscription<br>
            Inscrivez-vous pour créer votre compte.
        </p>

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
            <label for="name">Nom</label>
            <input type="text" name="name" id="name" required placeholder="name" required value="{{ old('name') }}">
        </div>
        

        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required placeholder="nom@example.com" required value="{{ old('email') }}">
        </div>
        

        <div>
            <label for="password">Mot de passe</label>
            <input type="password" name="password" required placeholder="passworld" id="password" required>
        </div>
        

        <div>
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" required placeholder="passworld ( et oui encore )" id="password_confirmation" required>
        </div>
        

        <button type="submit">S'inscrire</button>
    </form>

    <br><br>

    <p>
        Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
    </p>
</div>

</x-layout.app>