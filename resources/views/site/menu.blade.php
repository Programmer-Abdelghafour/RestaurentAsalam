<x-layouts.site title="Notre menu" description="Découvrez la carte du Goût Royal : entrées, plats, grillades, spécialités marocaines, desserts et boissons.">
    <x-site.page-hero eyebrow="La carte" title="Notre" highlight="menu" image="images/site/hero-3.jpg">
        Une carte de saison où la finesse française rencontre la générosité marocaine.
    </x-site.page-hero>

    @php $totalDishes = $categories->sum(fn ($category) => $category->availableDishes->count()); @endphp

    <section class="py-16 sm:py-20" data-menu data-active-category="{{ $activeCategory ?? 'all' }}">
        <div class="container-royal">
            <div class="sticky top-24 z-30 -mx-4 bg-forest-950/90 px-4 py-4 backdrop-blur-lg sm:mx-0 sm:rounded-3xl sm:border sm:border-white/8 sm:px-3 sm:py-3">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="scrollbar-none -mx-1 flex min-w-0 flex-1 gap-2 overflow-x-auto px-1 lg:flex-wrap lg:overflow-visible" role="tablist" aria-label="Catégories du menu">
                        <button type="button" role="tab" data-filter="all" class="filter-chip" aria-selected="true">
                            <x-icon name="grid" class="size-4" /> Tout <span class="filter-count">{{ $totalDishes }}</span>
                        </button>
                        @foreach ($categories as $category)
                            <button type="button" role="tab" data-filter="{{ $category->slug }}" class="filter-chip" aria-selected="false">
                                <x-icon :name="config('restaurant.category_icons.'.$category->slug, 'utensils')" class="size-4" />
                                {{ $category->name }} <span class="filter-count">{{ $category->availableDishes->count() }}</span>
                            </button>
                        @endforeach
                    </div>
                    <form action="{{ route('menu') }}" method="GET" class="relative shrink-0 lg:w-64" role="search" data-menu-search-form>
                        <label for="menu-search" class="sr-only">Rechercher dans le menu</label>
                        <x-icon name="search" class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-beige-300/60" />
                        <input id="menu-search" type="search" name="q" value="{{ $search }}" data-menu-search placeholder="Rechercher un plat…" class="field-input rounded-full py-2.5 pr-4 pl-11 text-sm" autocomplete="off">
                    </form>
                </div>
            </div>

            <div data-menu-summary @class(['mt-8 flex-wrap items-center gap-3 text-sm text-beige-200', 'flex' => $search !== '', 'hidden' => $search === ''])>
                    <span><span data-menu-count>{{ $totalDishes }}</span> résultat(s) pour <strong class="text-gold-400">« <span data-menu-term>{{ $search }}</span> »</strong></span>
                    <a href="{{ route('menu') }}" data-menu-clear class="inline-flex items-center gap-1 rounded-full border border-white/10 px-3 py-1 transition hover:border-gold-500 hover:text-gold-400"><x-icon name="x" class="size-3.5" /> Effacer</a>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" data-menu-grid>
                @foreach ($categories as $category)
                    @foreach ($category->availableDishes as $dish)
                        @php $dish->setRelation('category', $category); @endphp
                        <x-site.dish-card :dish="$dish" show-description class="menu-item reveal" style="--reveal-delay: {{ ($loop->index % 4) * 70 }}ms" />
                    @endforeach
                @endforeach
            </div>

            <div data-menu-empty @class(['mx-auto mt-10 max-w-md rounded-3xl border border-dashed border-white/10 p-12 text-center', 'hidden' => $totalDishes > 0])>
                <x-icon name="search" class="mx-auto size-10 text-gold-500/50" />
                <p class="mt-4 font-display text-xl text-beige-50">Aucun plat trouvé</p>
                <p class="mt-2 text-sm text-beige-300/70">Essayez une autre catégorie ou un autre mot-clé.</p>
                <a href="{{ route('menu') }}" class="btn-outline mt-6 px-5 py-2.5 text-sm">Voir toute la carte</a>
            </div>
        </div>
    </section>

    <section class="pb-24">
        <div class="container-royal">
            <div class="relative isolate overflow-hidden rounded-[2rem] border border-gold-500/25 px-8 py-14 text-center sm:px-16">
                <img src="{{ asset('images/site/interior-dark.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover" loading="lazy">
                <div class="absolute inset-0 -z-10 bg-forest-950/85"></div>
                <p class="script-title text-4xl text-gold-400 sm:text-5xl">Une envie particulière ?</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-beige-50 sm:text-4xl">Réservez votre table dès maintenant</h2>
                <p class="mx-auto mt-4 max-w-xl text-beige-200/80">Allergies, menu végétarien ou occasion spéciale : précisez vos souhaits lors de la réservation, notre chef s'occupe du reste.</p>
                <div class="mt-8 flex flex-col justify-center gap-4 sm:flex-row">
                    <a href="{{ route('reservation.create') }}" class="btn-gold px-8 py-4"><x-icon name="calendar" class="size-4" /> Réserver une table</a>
                    <a href="tel:{{ preg_replace('/\s+/', '', $settings['phone']) }}" class="btn-outline px-8 py-4"><x-icon name="phone" class="size-4" /> {{ $settings['phone'] }}</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
