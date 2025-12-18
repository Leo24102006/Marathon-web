<x-layout.app title="Interview">

    {{-- 1. DIV BLANCHE (Haut) --}}
    {{-- Espace blanc entre le Header et la vidéo --}}
    <div style="background-color: white; height: 150px; width: 100%;">
        {{-- Tu peux mettre du texte ici si besoin, ou laisser vide --}}
    </div>

    {{-- 2. LA VIDÉO CENTRALE --}}
    {{-- J'ai mis un fond noir autour pour faire ressortir la vidéo, style cinéma --}}
    <div style="background-color: black; padding: 50px 0; text-align: center;">

        {{-- Balise vidéo standard --}}
        {{-- 'controls' affiche lecture/pause/volume --}}
        {{-- 'width' adapte la taille --}}
        <video controls style="max-width: 80%; height: auto; border: 4px solid white; border-radius: 5px;">
            {{-- Pense à changer le chemin vers ta vraie vidéo d'interview --}}
            <source src="{{ asset('videos/danse.mp4') }}" type="video/mp4">
            Votre navigateur ne supporte pas la lecture de vidéos.
        </video>

    </div>

    {{-- 3. DIV BLANCHE (Bas) --}}
    {{-- Espace blanc entre la vidéo et le Footer --}}
    <div style="background-color: white; height: 150px; width: 100%;">
    </div>

</x-layout.app>