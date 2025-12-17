<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LenSymphony') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="font-sans bg-black text-white min-h-screen flex flex-col">

<div class="flex-grow flex items-center justify-center px-4 relative z-10">


    <div class="w-full max-w-md bg-[#181818] border border-white/10 text-white p-8 rounded-xl shadow-2xl mt-10">


        <div class="text-center mb-6">
            <span class="text-2xl font-bold tracking-tight">Ska</span>
        </div>

        {{ $slot }}

    </div>

</div>

<footer class="w-full border-t border-white/10 bg-[#121212] py-6 mt-auto">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <p class="text-gray-500 text-sm">
            &copy; {{ date('Y') }} Ska. Tous droits réservés.
        </p>
    </div>
</footer>
</body>
</html>
