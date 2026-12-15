<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion — Administration {{ $settings['name'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Manrope:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-forest-950">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden lg:block">
            <img src="{{ asset('images/site/interior-dark.jpg') }}" alt="" class="absolute inset-0 size-full animate-ken-burns object-cover">
            <div class="absolute inset-0 bg-linear-to-t from-forest-950 via-forest-950/60 to-forest-950/20"></div>
            <div class="absolute inset-x-0 bottom-0 p-14">
                <p class="script-title text-5xl text-gold-400">Bienvenue</p>
                <p class="mt-3 max-w-md font-display text-3xl font-bold text-beige-50">Pilotez votre restaurant avec élégance.</p>
                <p class="mt-3 max-w-md text-beige-200/70">Réservations, carte, messages et informations : tout {{ $settings['name'] }} en un seul endroit.</p>
            </div>
        </div>
        <div class="relative flex items-center justify-center bg-zellige px-6 py-12">
            <div class="w-full max-w-md">
                <x-site.logo />
                <h1 class="mt-10 font-display text-3xl font-bold text-beige-50">Espace administration</h1>
                <p class="mt-2 text-sm text-beige-300/70">Connectez-vous pour accéder au tableau de bord.</p>

                @if (session('success'))
                    <p class="mt-6 flex items-center gap-2 rounded-xl border border-forest-400/30 bg-forest-400/10 px-4 py-3 text-sm text-forest-100" role="status"><x-icon name="check-circle" class="size-4 text-gold-400" /> {{ session('success') }}</p>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" novalidate>
                    @csrf
                    <x-site.field name="email" label="Adresse e-mail" type="email" icon="mail" required autofocus autocomplete="username" placeholder="admin@legoutroyal.ma" />
                    <x-site.field name="password" label="Mot de passe" type="password" icon="lock" required autocomplete="current-password" placeholder="••••••••" />
                    <label class="flex items-center gap-3 text-sm text-beige-200">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded border-white/20 bg-forest-950 accent-gold-500"> Se souvenir de moi
                    </label>
                    <button type="submit" class="btn-gold w-full py-4" data-loading-text="Connexion…"><x-icon name="lock" class="size-4" /> Se connecter</button>
                </form>
                <a href="{{ route('home') }}" class="mt-8 inline-flex items-center gap-2 text-sm text-beige-300/70 transition hover:text-gold-400"><x-icon name="arrow-left" class="size-4" /> Retour au site</a>
            </div>
        </div>
    </div>
</body>
</html>
