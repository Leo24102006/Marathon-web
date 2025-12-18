<x-layout.app title="Connexion">
     <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">
        <div class="blanc"></div>

    <div class="formulaire-contact">
        <h1>Connexion</h1>
        <p>
            Bienvenue dans notre page de connexion<br>
            Connectez-vous pour accéder à votre compte.
        </p>
    <form action="{{route("login")}}" method="post">
        @csrf

        <div>
            <label for="email">Votre adresse email :</label>
            <input type="email" name="email" required placeholder="vous@example.com"/><br/>
        </div>

        <div>
            <label for="password">Votre mot de passe :</label>
            <input type="password" name="password" required placeholder="password"/><br/>
        </div>

        Remember me<input type="checkbox" name="remember"/><br/>

        <button type="submit">Se connecter</button>
    </form>
    </div>
</x-layout.app>