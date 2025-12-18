<x-layout.app>
    <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

    <div class="blanc"></div>
    <div class="formulaire-contact">
        <h1>Contactez-nous</h1>
        <p>
            Une question, une suggestion ou un problème ?<br>
            Notre équipe vous répondra dans les plus brefs délais.
        </p>

        <form action="{{ route('contact.submit') }}" method="POST">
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

            <div style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 20px;">
                <input type="checkbox" id="consent" name="consent" required style="width: auto; margin-top: 4px;">

                <label for="consent" style="font-weight: normal; text-transform: none; font-size: 0.85rem; line-height: 1.4;">
                    En soumettant ce formulaire, j'accepte que les informations saisies soient exploitées dans le cadre du traitement de ma demande de contact.
                </label>
            </div>

            <button type="submit">
                Envoyer le message
            </button>
        </form>
    </div>
</x-layout.app>