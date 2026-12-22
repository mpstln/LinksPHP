<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Quick Links') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-body">
        <x-marquee-bg />

        <div class="guest-wrapper">
            <a href="/" class="brand-logo text-xl">QUICK LINKS</a>

            <div class="guest-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
