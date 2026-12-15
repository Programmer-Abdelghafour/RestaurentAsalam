<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-pt-28">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' — '.$settings['name'] : $settings['name'].' · Restaurant français & marocain à Marrakech' }}</title>
    <meta name="description" content="{{ $description ?? $settings['name'].' : restaurant gastronomique français & marocain à Marrakech. Réservez votre table en ligne.' }}">
    <meta name="theme-color" content="#061510">
    <meta property="og:title" content="{{ $settings['name'] }}">
    <meta property="og:image" content="{{ asset('images/site/hero-1.jpg') }}">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'%3E%3Ccircle cx='24' cy='24' r='24' fill='%230c2219'/%3E%3Cpath d='M14 18l4 3.5L24 13l6 8.5 4-3.5-2.2 9H16.2z' fill='%23d4a64a'/%3E%3Cpath d='M12 33h24' stroke='%23d4a64a' stroke-width='2'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,500;1,600;1,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden">
    <a href="#contenu" class="sr-only z-[90] rounded-full bg-gold-500 px-4 py-2 text-forest-950 focus:not-sr-only focus:fixed focus:top-4 focus:left-4">Aller au contenu</a>

    <x-site.header />

    <main id="contenu">
        {{ $slot }}
    </main>

    <x-site.footer />
    <x-site.dish-modal />
    <x-site.search-overlay />
    <x-flash />
</body>
</html>
