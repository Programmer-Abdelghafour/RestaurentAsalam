@props(['title' => 'Tableau de bord', 'subtitle' => null])
@php
    $nav = [
        ['Tableau de bord', 'dashboard', 'admin.dashboard', 'admin.dashboard', null],
        ['Réservations', 'calendar', 'admin.reservations.index', 'admin.reservations.*', $adminCounters['pendingReservations']],
        ['Plats', 'utensils', 'admin.dishes.index', 'admin.dishes.*', null],
        ['Catégories', 'layers', 'admin.categories.index', 'admin.categories.*', null],
        ['Messages', 'message', 'admin.messages.index', 'admin.messages.*', $adminCounters['unreadMessages']],
        ['Newsletter', 'newspaper', 'admin.subscribers.index', 'admin.subscribers.*', null],
        ['Paramètres', 'settings', 'admin.settings.edit', 'admin.settings.*', null],
    ];
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} — Administration {{ $settings['name'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-forest-950 text-beige-100" data-admin>
    <div data-admin-backdrop class="fixed inset-0 z-40 hidden bg-forest-950/80 backdrop-blur-sm lg:hidden"></div>

    <aside data-admin-sidebar class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-white/5 bg-forest-900 transition-transform duration-300 lg:translate-x-0">
        <div class="flex h-20 items-center justify-between px-6">
            <x-site.logo compact />
            <button type="button" data-admin-sidebar-close class="grid size-9 place-items-center rounded-lg text-beige-300 hover:bg-white/5 lg:hidden" aria-label="Fermer le menu"><x-icon name="x" class="size-5" /></button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-4" aria-label="Administration">
            <p class="px-3 pb-2 text-[11px] font-semibold tracking-[0.2em] text-beige-300/40 uppercase">Gestion</p>
            @foreach ($nav as [$label, $icon, $route, $pattern, $badge])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" @class([
                    'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all',
                    'bg-gold-500 text-forest-950 shadow-gold' => $active,
                    'text-beige-200/75 hover:bg-white/5 hover:text-beige-50' => ! $active,
                ]) @if ($active) aria-current="page" @endif>
                    <x-icon :name="$icon" class="size-5" />
                    <span class="flex-1">{{ $label }}</span>
                    @if ($badge)
                        <span @class(['rounded-full px-2 py-0.5 text-[11px] font-bold', 'bg-forest-950/20 text-forest-950' => $active, 'bg-gold-500/15 text-gold-400' => ! $active])>{{ $badge }}</span>
                    @endif
                </a>
            @endforeach

            <p class="px-3 pt-6 pb-2 text-[11px] font-semibold tracking-[0.2em] text-beige-300/40 uppercase">Site</p>
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-beige-200/75 transition hover:bg-white/5 hover:text-beige-50"><x-icon name="external" class="size-5" /> Voir le site</a>
            <a href="{{ route('menu') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-beige-200/75 transition hover:bg-white/5 hover:text-beige-50"><x-icon name="eye" class="size-5" /> Menu public</a>
        </nav>

        <div class="m-4 overflow-hidden rounded-2xl border border-gold-500/20 bg-linear-to-br from-gold-500/15 to-transparent p-5">
            <x-icon name="crown" class="size-6 text-gold-400" />
            <p class="mt-3 text-sm font-semibold text-beige-50">{{ $settings['name'] }}</p>
            <p class="mt-1 text-xs text-beige-300/60">{{ $settings['city'] }}</p>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="sticky top-0 z-30 border-b border-white/5 bg-forest-950/85 backdrop-blur-xl">
            <div class="flex h-20 items-center gap-4 px-4 sm:px-8">
                <button type="button" data-admin-sidebar-open class="grid size-10 place-items-center rounded-xl border border-white/10 text-beige-100 lg:hidden" aria-label="Ouvrir le menu"><x-icon name="menu" class="size-5" /></button>
                <div class="min-w-0 flex-1">
                    <h1 class="truncate font-display text-xl font-bold text-beige-50 sm:text-2xl">{{ $title }}</h1>
                    @if ($subtitle)<p class="hidden truncate text-xs text-beige-300/60 sm:block">{{ $subtitle }}</p>@endif
                </div>
                <form action="{{ route('admin.reservations.index') }}" method="GET" class="relative hidden md:block" role="search">
                    <label for="admin-search" class="sr-only">Rechercher une réservation</label>
                    <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-beige-300/50" />
                    <input id="admin-search" type="search" name="q" placeholder="Rechercher une réservation…" class="admin-input w-64 pl-10">
                </form>
                <a href="{{ route('admin.reservations.index', ['statut' => 'pending']) }}" class="relative grid size-10 place-items-center rounded-xl border border-white/10 text-beige-200 transition hover:border-gold-500/50 hover:text-gold-400" aria-label="Réservations en attente">
                    <x-icon name="bell" class="size-5" />
                    @if ($adminCounters['pendingReservations'])
                        <span class="absolute -top-1.5 -right-1.5 grid min-w-5 place-items-center rounded-full bg-gold-500 px-1 text-[10px] font-bold text-forest-950">{{ $adminCounters['pendingReservations'] }}</span>
                    @endif
                </a>
                <div class="relative" data-dropdown>
                    <button type="button" data-dropdown-toggle class="flex items-center gap-3 rounded-xl py-1 pr-2 pl-1 transition hover:bg-white/5" aria-expanded="false" aria-haspopup="true">
                        <span class="grid size-10 place-items-center rounded-xl bg-gold-500 font-display font-bold text-forest-950">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <span class="hidden text-left sm:block">
                            <span class="block text-sm font-semibold text-beige-50">{{ $user->name }}</span>
                            <span class="block text-xs text-beige-300/60">Administrateur</span>
                        </span>
                        <x-icon name="chevron-down" class="hidden size-4 text-beige-300/60 sm:block" />
                    </button>
                    <div data-dropdown-menu class="absolute right-0 mt-2 hidden w-56 overflow-hidden rounded-2xl border border-white/10 bg-forest-900 shadow-2xl">
                        <div class="border-b border-white/5 px-4 py-3">
                            <p class="truncate text-sm font-semibold text-beige-50">{{ $user->name }}</p>
                            <p class="truncate text-xs text-beige-300/60">{{ $user->email }}</p>
                        </div>
                        <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-beige-200 hover:bg-white/5"><x-icon name="settings" class="size-4" /> Paramètres</a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 px-4 py-2.5 text-sm text-red-300 hover:bg-red-500/10"><x-icon name="logout" class="size-4" /> Déconnexion</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="px-4 py-8 sm:px-8">
            {{ $slot }}
        </main>
    </div>

    <x-flash />
</body>
</html>
