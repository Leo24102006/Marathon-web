<x-layout.app title="Connexion">
     <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">
        <div class="blanc"></div>

    <div class="formulaire-contact">
        <h1>Connexion</h1>
        <p>
            Bienvenue dans notre page de connexion<br>
            Connectez-vous pour accéder à votre compte.
        </p>
        <form action="{{ route('login') }}" method="post">
            @csrf

            <div>
                <label for="email">Votre adresse email :</label>

                <input type="email" id="email" name="email" required
                       value="{{ old('email') }}"
                       placeholder="vous@example.com"
                       style="@error('email') border-color: red; @enderror">

                @error('email')
                <div style="color: red; font-size: 0.9em; margin-top: 5px; font-weight: bold;">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <br>

            <div>
                <label for="password">Votre mot de passe :</label>
                <input type="password" id="password" name="password" required
                       placeholder="Votre mot de passe"
                       style="@error('password') border-color: red; @enderror">

                @error('password')
                <div style="color: red; font-size: 0.9em; margin-top: 5px; font-weight: bold;">
                    {{ $message }}
                </div>
                @enderror
            </div>

        <div class="checkbox-group">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">
                Se souvenir de moi
            </label>
        </div>

        <button type="submit">Se connecter</button>
    </form>
    </div>
</x-layout.app>