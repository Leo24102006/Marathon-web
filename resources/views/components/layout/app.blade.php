<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Marathon du Web' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<x-navbar />

<main>
    @if (session('success'))
        <div class="flash-notification">
            ✅ &nbsp; <b>{{ session('success') }}</b>
        </div>
    @endif

    {{ $slot }}
</main>

<footer>  

<a href="{{ route('accueil') }}">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Footer">
    </a>
    
 <div class="mention">
        <h4>IUT de Lens</h4>
        <p>Marathon du Web - {{ date('Y') }}</p>
    </div>

    <img src="{{ asset('images/homme_gauche.png') }}" alt="homme ska" class="persofooter">

</footer>

</body>
</html>