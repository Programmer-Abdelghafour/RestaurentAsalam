<div data-search-overlay class="pointer-events-none fixed inset-0 z-[70] opacity-0 transition-opacity duration-300" role="dialog" aria-modal="true" aria-label="Rechercher un plat" aria-hidden="true">
    <div data-search-close class="absolute inset-0 bg-forest-950/95 backdrop-blur-md"></div>
    <div class="relative container-royal pt-32">
        <button type="button" data-search-close class="absolute top-8 right-6 grid size-12 place-items-center rounded-full border border-white/10 text-beige-50 transition hover:border-gold-500 hover:text-gold-400" aria-label="Fermer la recherche">
            <x-icon name="x" />
        </button>
        <p class="eyebrow justify-center text-center">Notre carte</p>
        <form action="{{ route('menu') }}" method="GET" class="mx-auto mt-6 max-w-2xl">
            <label for="global-search" class="sr-only">Rechercher un plat</label>
            <div class="relative">
                <input id="global-search" data-search-input type="search" name="q" placeholder="Tajine, entrecôte, macarons…" class="w-full border-b-2 border-gold-500/40 bg-transparent py-5 pr-14 font-display text-3xl text-beige-50 placeholder-beige-300/30 transition focus:border-gold-400 focus:outline-none sm:text-4xl" autocomplete="off">
                <button type="submit" class="absolute top-1/2 right-0 grid size-12 -translate-y-1/2 place-items-center rounded-full bg-gold-500 text-forest-950 transition hover:bg-gold-400" aria-label="Lancer la recherche">
                    <x-icon name="arrow-right" />
                </button>
            </div>
            <div class="mt-6 flex flex-wrap justify-center gap-2 text-sm">
                @foreach (['Tajine', 'Couscous', 'Entrecôte', 'Saumon', 'Fondant'] as $suggestion)
                    <a href="{{ route('menu', ['q' => $suggestion]) }}" class="rounded-full border border-white/10 px-4 py-1.5 text-beige-200 transition hover:border-gold-500 hover:text-gold-400">{{ $suggestion }}</a>
                @endforeach
            </div>
        </form>
    </div>
</div>
