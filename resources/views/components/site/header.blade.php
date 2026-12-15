@php
    $links = [
        ['label' => 'Accueil', 'icon' => 'home', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Menu', 'icon' => 'utensils', 'url' => route('menu'), 'active' => request()->routeIs('menu')],
        ['label' => 'À propos', 'icon' => 'users', 'url' => route('home').'#about', 'active' => false],
        ['label' => 'Avis', 'icon' => 'star', 'url' => route('home').'#avis', 'active' => false],
        ['label' => 'Contact', 'icon' => 'mail', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
@endphp

<header data-header class="fixed inset-x-0 top-0 z-50 transition-all duration-500">
    <div class="container-royal">
        <div data-header-inner class="mt-3 flex items-center justify-between gap-4 rounded-full border border-transparent px-3 py-2.5 transition-all duration-500 sm:px-4">
            <x-site.logo />

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigation principale">
                @foreach ($links as $link)
                    <a href="{{ $link['url'] }}" @class(['nav-pill', 'nav-pill-active' => $link['active']]) @if ($link['active']) aria-current="page" @endif>
                        <x-icon :name="$link['icon']" class="size-4" />
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                <button type="button" data-search-open class="grid size-11 place-items-center rounded-full text-beige-100 transition hover:bg-white/5 hover:text-gold-400" aria-label="Rechercher un plat">
                    <x-icon name="search" />
                </button>
                <a href="{{ route('reservation.create') }}" class="btn-gold hidden px-5 py-2.5 sm:inline-flex">
                    <x-icon name="calendar" class="size-4" /> Réserver une table
                </a>
                <button type="button" data-mobile-toggle class="grid size-11 place-items-center rounded-full border border-white/10 text-beige-100 transition hover:border-gold-500 lg:hidden" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="mobile-menu">
                    <x-icon name="menu" />
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" data-mobile-menu class="pointer-events-none fixed inset-0 z-50 lg:hidden" aria-hidden="true">
        <div data-mobile-backdrop class="absolute inset-0 bg-forest-950/80 opacity-0 backdrop-blur-sm transition-opacity duration-300"></div>
        <div data-mobile-panel class="absolute inset-y-0 right-0 flex w-[85%] max-w-sm translate-x-full flex-col bg-forest-900 bg-zellige p-6 shadow-2xl transition-transform duration-500 ease-out">
            <div class="flex items-center justify-between">
                <x-site.logo compact />
                <button type="button" data-mobile-close class="grid size-11 place-items-center rounded-full border border-white/10 text-beige-100" aria-label="Fermer le menu">
                    <x-icon name="x" />
                </button>
            </div>
            <nav class="mt-10 flex flex-col gap-2" aria-label="Navigation mobile">
                @foreach ($links as $link)
                    <a href="{{ $link['url'] }}" data-mobile-link @class([
                        'flex items-center gap-4 rounded-2xl px-4 py-3.5 font-display text-xl transition',
                        'bg-gold-500/15 text-gold-400' => $link['active'],
                        'text-beige-100 hover:bg-white/5 hover:text-gold-400' => ! $link['active'],
                    ])>
                        <x-icon :name="$link['icon']" class="size-5" /> {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="mt-auto space-y-4">
                <a href="{{ route('reservation.create') }}" class="btn-gold w-full"><x-icon name="calendar" class="size-4" /> Réserver une table</a>
                <a href="tel:{{ preg_replace('/\s+/', '', $settings['phone']) }}" class="flex items-center justify-center gap-2 text-sm text-beige-200"><x-icon name="phone" class="size-4 text-gold-400" /> {{ $settings['phone'] }}</a>
            </div>
        </div>
    </div>
</header>
