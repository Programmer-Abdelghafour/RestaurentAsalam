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

    @php $whatsappNumber = preg_replace('/\D+/', '', $settings['whatsapp'] ?? '') ?: preg_replace('/\D+/', '', config('restaurant.defaults.whatsapp', '')); @endphp
    @if ($whatsappNumber)
        <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Bonjour, je souhaite réserver une table.') }}"
           target="_blank" rel="noopener" aria-label="Réserver sur WhatsApp"
           style="position:fixed;right:20px;bottom:20px;z-index:9999;width:58px;height:58px;border-radius:50%;background:#25D366;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(0,0,0,.3)">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
        </a>
    @endif
</body>
</html>
