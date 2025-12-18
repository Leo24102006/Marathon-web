<x-layout.app>
    <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

    <div class="blanc"></div>
    <div class="formulaire-contact">
        <h1>Contactez-nous</h1>
        <p>
            Une question, une suggestion ou un problème ?<br>
            Notre équipe vous répondra dans les plus brefs délais.
        </p>

        <form action="#" method="POST">
            @csrf

            <div>
                <label for="email">Votre adresse email :</label>
                <input type="email" id="email" name="email" required placeholder="vous@exemple.com">
            </div>

            <br>

            <div>
                <label for="message">Votre message :</label>
                <textarea id="message" name="message" rows="5" required placeholder="Dites-nous tout..."></textarea>
            </div>

            <br>

            <button type="submit">
                Envoyer le message
            </button>
        </form>
    </div>
</x-layout.app>