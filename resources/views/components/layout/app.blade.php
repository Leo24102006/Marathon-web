<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LenSymphony') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans bg-black text-white min-h-screen flex flex-col justify-between">

<x-header />

<main class="flex-grow container mx-auto px-4 py-8">
    {{ $slot }}
</main>

<x-footer />

</body>
</html>