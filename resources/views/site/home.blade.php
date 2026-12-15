<x-layouts.site>
    {{-- HERO --}}
    <section data-hero class="relative isolate flex min-h-[100svh] items-center overflow-hidden pt-28 pb-24">
        @foreach ([['hero-1.jpg', 'Salle du restaurant dressée pour le dîner'], ['hero-2.jpg', 'Tajine d\'agneau traditionnel'], ['hero-3.jpg', 'Filet de bœuf grillé au feu de bois']] as $i => [$image, $alt])
            <div data-hero-slide @class(['absolute inset-0 -z-20 transition-opacity duration-[1400ms] ease-out', 'opacity-100' => $i === 0, 'opacity-0' => $i !== 0]) aria-hidden="{{ $i === 0 ? 'false' : 'true' }}">
                <img src="{{ asset('images/site/'.$image) }}" alt="{{ $alt }}" @class(['size-full object-cover', 'animate-ken-burns' => $i === 0]) @if ($i > 0) loading="lazy" @endif>
            </div>
        @endforeach
        <div class="absolute inset-0 -z-10 bg-linear-to-r from-forest-950 via-forest-950/80 to-forest-950/10"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-40 bg-linear-to-t from-forest-950 to-transparent"></div>

        <div class="container-royal">
            <div class="max-w-2xl">
                <p class="inline-flex animate-fade-up items-center gap-2 rounded-full border border-gold-500/40 bg-forest-950/50 px-4 py-2 text-xs font-semibold text-beige-100 backdrop-blur">
                    <x-icon name="crown" class="size-4 text-gold-400" /> Bienvenue chez <span class="text-gold-400">{{ $settings['name'] }}</span>
                </p>
                <h1 class="mt-7 animate-fade-up font-display text-5xl leading-[1.02] font-bold text-beige-50 [animation-delay:120ms] sm:text-6xl lg:text-7xl">
                    Une expérience culinaire <span class="text-gradient-gold block italic">inoubliable</span>
                </h1>
                <p class="mt-7 max-w-xl animate-fade-up text-base leading-relaxed text-beige-200/85 [animation-delay:240ms] sm:text-lg">
                    Savourez l'alliance raffinée de la gastronomie française et des saveurs marocaines, préparée avec passion dans un cadre somptueux au cœur de Marrakech.
                </p>
                <div class="mt-10 flex animate-fade-up flex-col gap-4 [animation-delay:360ms] sm:flex-row">
                    <a href="{{ route('menu') }}" class="btn-gold px-8 py-4">Découvrir le menu <x-icon name="arrow-right" class="size-4" /></a>
                    <a href="{{ route('reservation.create') }}" class="btn-outline px-8 py-4"><x-icon name="calendar" class="size-4" /> Réserver une table</a>
                </div>
            </div>
        </div>

        <div class="absolute inset-x-0 bottom-10">
            <div class="container-royal flex items-center justify-between">
                <div class="flex items-center gap-2" role="tablist" aria-label="Diapositives">
                    @for ($i = 0; $i < 3; $i++)
                        <button type="button" data-hero-dot="{{ $i }}" @class(['h-2 rounded-full transition-all duration-500', 'w-8 bg-gold-500' => $i === 0, 'w-2 bg-beige-200/40 hover:bg-beige-200/70' => $i !== 0]) aria-label="Diapositive {{ $i + 1 }}"></button>
                    @endfor
                </div>
                <div class="flex gap-3">
                    <button type="button" data-hero-prev class="grid size-11 place-items-center rounded-full border border-beige-100/30 text-beige-50 transition hover:border-gold-400 hover:bg-gold-500 hover:text-forest-950" aria-label="Diapositive précédente"><x-icon name="chevron-left" /></button>
                    <button type="button" data-hero-next class="grid size-11 place-items-center rounded-full border border-beige-100/30 text-beige-50 transition hover:border-gold-400 hover:bg-gold-500 hover:text-forest-950" aria-label="Diapositive suivante"><x-icon name="chevron-right" /></button>
                </div>
            </div>
        </div>
    </section>

    {{-- FEATURES STRIP --}}
    <section class="relative z-10 -mt-6">
        <div class="container-royal">
            <div class="glass-card reveal grid grid-cols-2 gap-y-6 p-6 lg:grid-cols-4 lg:divide-x lg:divide-white/10 lg:p-7">
                @foreach ([
                    ['chef-hat', 'Plats d\'exception', 'Produits frais du terroir'],
                    ['award', 'Cadre somptueux', 'Hivernage, Marrakech'],
                    ['headset', 'Service attentionné', 'Toujours à votre écoute'],
                    ['star', 'Avis clients', '4,9/5 · ★★★★★'],
                ] as [$icon, $title, $text])
                    <div class="flex items-center gap-4 lg:justify-center lg:px-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-gold-500/10 text-gold-400"><x-icon :name="$icon" class="size-6" /></span>
                        <div>
                            <p class="text-sm font-semibold text-beige-50">{{ $title }}</p>
                            <p class="mt-0.5 text-xs text-beige-300/70">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SIGNATURE DISHES --}}
    <section class="py-24 sm:py-28">
        <div class="container-royal">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <x-site.section-heading eyebrow="La carte du chef" title="Nos plats" highlight="signatures" />
                <a href="{{ route('menu') }}" class="btn-outline reveal shrink-0 self-start px-5 py-2.5 sm:self-auto">Voir tout le menu <x-icon name="arrow-right" class="size-4" /></a>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($featuredDishes->take(4) as $dish)
                    <x-site.dish-card :dish="$dish" class="reveal" style="--reveal-delay: {{ $loop->index * 90 }}ms" />
                @endforeach

                <a href="{{ route('reservation.create') }}" class="group reveal relative isolate flex min-h-80 flex-col justify-end overflow-hidden rounded-3xl border border-gold-500/30 p-6 text-center sm:col-span-2 lg:col-span-1" style="--reveal-delay: 360ms">
                    <img src="{{ asset('images/site/interior-dark.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy">
                    <div class="absolute inset-0 -z-10 bg-linear-to-t from-forest-950 via-forest-950/70 to-forest-950/20"></div>
                    <p class="script-title text-5xl text-beige-50">Bon appétit !</p>
                    <span class="mx-auto mt-2 h-0.5 w-24 rounded-full bg-gold-500"></span>
                    <p class="mt-6 font-display text-2xl font-bold text-beige-50">Le Goût <span class="text-gold-400">Royal</span></p>
                    <p class="mt-2 text-sm text-beige-200/80">Plus qu'un restaurant, une expérience <x-icon name="heart" class="inline size-3.5 fill-gold-500 text-gold-500" /></p>
                    <span class="mt-5 inline-flex items-center justify-center gap-2 text-sm font-semibold text-gold-400 transition group-hover:gap-3">Réserver <x-icon name="arrow-right" class="size-4" /></span>
                </a>
            </div>

            @if ($featuredDishes->count() > 4)
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredDishes->slice(4) as $dish)
                        <x-site.dish-card :dish="$dish" class="reveal" style="--reveal-delay: {{ $loop->index * 90 }}ms" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ABOUT --}}
    <section id="about" class="relative scroll-mt-24 overflow-hidden bg-cream py-24 text-forest-900 sm:py-32">
        <div class="absolute top-0 right-0 h-full w-1/3 bg-beige-100"></div>
        <div class="relative container-royal grid items-center gap-16 lg:grid-cols-2">
            <div class="reveal relative">
                <div class="relative overflow-hidden rounded-[2rem] shadow-2xl">
                    <img src="{{ asset('images/site/interior.jpg') }}" alt="La salle du restaurant {{ $settings['name'] }}" class="aspect-[4/5] w-full object-cover sm:aspect-[5/5]" loading="lazy">
                </div>
                <div class="absolute -right-4 -bottom-10 hidden w-56 overflow-hidden rounded-3xl border-8 border-cream shadow-2xl sm:block lg:-right-10">
                    <img src="{{ asset('images/dishes/tajine-agneau.jpg') }}" alt="Tajine d'agneau" class="aspect-square w-full object-cover" loading="lazy">
                </div>
                <div class="absolute top-8 -left-4 rounded-3xl bg-forest-900 px-6 py-5 text-center shadow-2xl sm:-left-8">
                    <p class="font-display text-5xl font-bold text-gold-400">15</p>
                    <p class="mt-1 text-xs font-semibold tracking-[0.2em] text-beige-200 uppercase">Ans d'excellence</p>
                </div>
            </div>

            <div>
                <x-site.section-heading eyebrow="Notre histoire" title="L'art de recevoir," highlight="à la marocaine" light>
                    {{ $settings['about'] }}
                </x-site.section-heading>

                <div class="reveal mt-8 grid gap-5 sm:grid-cols-2" style="--reveal-delay: 220ms">
                    @foreach ([['leaf', 'Produits du terroir', 'Marchés locaux et producteurs de l\'Atlas.'], ['wine', 'Accords raffinés', 'Une cave et des créations sans alcool.'], ['sparkles', 'Cadre d\'exception', 'Riad contemporain et patio arboré.'], ['users', 'Événements privés', 'Mariages, dîners d\'affaires, anniversaires.']] as [$icon, $title, $text])
                        <div class="flex gap-4">
                            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-forest-900 text-gold-400"><x-icon :name="$icon" class="size-5" /></span>
                            <div>
                                <p class="font-semibold text-forest-900">{{ $title }}</p>
                                <p class="mt-1 text-sm text-forest-800/70">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <dl class="reveal mt-10 grid grid-cols-3 gap-4 border-t border-forest-900/10 pt-8" style="--reveal-delay: 300ms">
                    @foreach ([['36+', 'Créations à la carte'], ['4,9', 'Note moyenne'], ['25k', 'Convives par an']] as [$value, $label])
                        <div>
                            <dt class="sr-only">{{ $label }}</dt>
                            <dd class="font-display text-3xl font-bold text-forest-900 sm:text-4xl">{{ $value }}</dd>
                            <dd class="mt-1 text-xs font-medium tracking-wide text-forest-800/60 uppercase">{{ $label }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    {{-- CATEGORIES --}}
    <section class="relative bg-forest-950 bg-zellige py-24 sm:py-28">
        <div class="container-royal">
            <x-site.section-heading eyebrow="Explorez" title="Une carte," highlight="mille saveurs" align="center">
                Des entrées délicates aux spécialités marocaines mijotées, laissez-vous guider à travers nos univers.
            </x-site.section-heading>

            <div class="mt-14 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($categories as $category)
                    <a href="{{ route('menu', ['categorie' => $category->slug]) }}" class="group reveal flex flex-col items-center rounded-3xl border border-white/8 bg-forest-900/60 px-4 py-8 text-center transition-all duration-500 hover:-translate-y-1.5 hover:border-gold-500/50 hover:bg-forest-800/70" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="grid size-16 place-items-center rounded-full border border-gold-500/30 text-gold-400 transition-all duration-500 group-hover:scale-110 group-hover:bg-gold-500 group-hover:text-forest-950">
                            <x-icon :name="config('restaurant.category_icons.'.$category->slug, 'utensils')" class="size-7" />
                        </span>
                        <p class="mt-5 font-display text-lg font-semibold text-beige-50">{{ $category->name }}</p>
                        <p class="mt-1 text-xs text-beige-300/60">{{ $category->dishes_count }} {{ Str::plural('création', $category->dishes_count) }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CHEF --}}
    <section class="relative overflow-hidden py-24 sm:py-32">
        <div class="absolute top-1/2 left-1/2 size-[40rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-gold-500/5 blur-3xl"></div>
        <div class="relative container-royal grid items-center gap-14 lg:grid-cols-12">
            <div class="reveal relative lg:col-span-5">
                <div class="absolute -inset-4 rounded-[2.5rem] border border-gold-500/30"></div>
                <img src="{{ asset('images/site/chef.jpg') }}" alt="Chef Karim Benali" class="relative aspect-[4/5] w-full rounded-[2rem] object-cover shadow-2xl" loading="lazy">
                <div class="absolute -bottom-6 left-6 flex items-center gap-3 rounded-2xl border border-gold-500/30 bg-forest-900/95 px-5 py-4 shadow-2xl backdrop-blur">
                    <x-icon name="award" class="size-8 text-gold-400" />
                    <div>
                        <p class="text-sm font-semibold text-beige-50">Meilleur Chef 2024</p>
                        <p class="text-xs text-beige-300/70">Gault & Millau Maroc</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 lg:col-start-7">
                <x-site.section-heading eyebrow="Le chef" title="Karim Benali," highlight="l'âme de nos cuisines" />
                <figure class="reveal mt-8" style="--reveal-delay: 160ms">
                    <x-icon name="quote" class="size-10 text-gold-500/40" />
                    <blockquote class="mt-4 font-display text-xl leading-relaxed text-beige-100 italic sm:text-2xl">
                        « Ma cuisine est un voyage entre Paris et Marrakech. Je marie la rigueur des techniques françaises à la générosité des épices de mon enfance. »
                    </blockquote>
                    <figcaption class="mt-6 flex items-center gap-4">
                        <span class="script-title text-4xl text-gold-400">Karim Benali</span>
                        <span class="text-xs tracking-[0.2em] text-beige-300/70 uppercase">Chef exécutif</span>
                    </figcaption>
                </figure>
                <ul class="reveal mt-10 grid gap-4 sm:grid-cols-3" style="--reveal-delay: 240ms">
                    @foreach ([['20 ans', 'd\'expérience'], ['Paris', 'Formé chez les grands'], ['3', 'Distinctions']] as [$value, $label])
                        <li class="rounded-2xl border border-white/8 bg-forest-900/60 p-5">
                            <p class="font-display text-2xl font-bold text-gold-400">{{ $value }}</p>
                            <p class="mt-1 text-sm text-beige-200/70">{{ $label }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- GALLERY --}}
    <section class="bg-forest-900/40 py-24 sm:py-28">
        <div class="container-royal">
            <x-site.section-heading eyebrow="Galerie" title="Instants" highlight="gourmands" align="center">
                Un aperçu de nos assiettes, de notre salle et de l'atmosphère unique du Goût Royal.
            </x-site.section-heading>

            @php
                $gallery = [
                    ['gallery-1.jpg', 'Table garnie de mets', 'sm:col-span-2 sm:row-span-2'],
                    ['gallery-2.jpg', 'Boulettes aux herbes', ''],
                    ['gallery-3.jpg', 'Cocktail signature', ''],
                    ['gallery-5.jpg', 'Assortiment de bouchées', ''],
                    ['chef-flame.jpg', 'Le chef en cuisine', 'sm:row-span-2'],
                    ['gallery-4.jpg', 'Brunch royal', ''],
                    ['gallery-8.jpg', 'Dégustation de vins', 'sm:col-span-2'],
                    ['gallery-6.jpg', 'Cocktails colorés', ''],
                ];
            @endphp
            <div data-gallery class="mt-14 grid auto-rows-[200px] grid-cols-2 gap-4 sm:grid-cols-4 lg:auto-rows-[240px]">
                @foreach ($gallery as [$image, $alt, $span])
                    <button type="button" data-gallery-item data-src="{{ asset('images/site/'.$image) }}" data-alt="{{ $alt }}" class="group reveal relative overflow-hidden rounded-3xl {{ $span }}" style="--reveal-delay: {{ ($loop->index % 4) * 80 }}ms" aria-label="Agrandir : {{ $alt }}">
                        <img src="{{ asset('images/site/'.$image) }}" alt="{{ $alt }}" loading="lazy" class="size-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <span class="absolute inset-0 grid place-items-center bg-forest-950/0 transition-colors duration-500 group-hover:bg-forest-950/50">
                            <span class="grid size-12 scale-50 place-items-center rounded-full bg-gold-500 text-forest-950 opacity-0 transition-all duration-500 group-hover:scale-100 group-hover:opacity-100"><x-icon name="zoom" /></span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        <div data-lightbox class="pointer-events-none fixed inset-0 z-[75] grid place-items-center bg-forest-950/95 p-4 opacity-0 backdrop-blur transition-opacity duration-300" role="dialog" aria-modal="true" aria-label="Galerie" aria-hidden="true">
            <button type="button" data-lightbox-close class="absolute top-6 right-6 grid size-12 place-items-center rounded-full border border-white/15 text-beige-50 transition hover:bg-gold-500 hover:text-forest-950" aria-label="Fermer"><x-icon name="x" /></button>
            <button type="button" data-lightbox-prev class="absolute left-4 grid size-12 place-items-center rounded-full border border-white/15 text-beige-50 transition hover:bg-gold-500 hover:text-forest-950" aria-label="Image précédente"><x-icon name="chevron-left" /></button>
            <img data-lightbox-image src="" alt="" class="max-h-[85vh] max-w-full rounded-2xl object-contain shadow-2xl">
            <button type="button" data-lightbox-next class="absolute right-4 grid size-12 place-items-center rounded-full border border-white/15 text-beige-50 transition hover:bg-gold-500 hover:text-forest-950" aria-label="Image suivante"><x-icon name="chevron-right" /></button>
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    <section id="avis" class="scroll-mt-24 bg-cream py-24 text-forest-900 sm:py-28">
        <div class="container-royal">
            <x-site.section-heading eyebrow="Avis clients" title="Ils ont vécu" highlight="l'expérience" align="center" light>
                Note moyenne de 4,9/5 sur plus de 1 200 avis vérifiés.
            </x-site.section-heading>

            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($testimonials as $testimonial)
                    <figure class="reveal flex flex-col rounded-3xl border border-forest-900/8 bg-white p-7 shadow-[0_20px_50px_-30px_rgba(12,34,25,0.35)] transition-all duration-500 hover:-translate-y-1.5" style="--reveal-delay: {{ $loop->index * 90 }}ms">
                        <div class="flex gap-1 text-gold-500">
                            @for ($i = 0; $i < $testimonial['rating']; $i++)
                                <x-icon name="star" class="size-4 fill-current" stroke="0" />
                            @endfor
                        </div>
                        <blockquote class="mt-5 flex-1 text-sm leading-relaxed text-forest-800/80">« {{ $testimonial['text'] }} »</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3 border-t border-forest-900/8 pt-5">
                            <span class="grid size-11 place-items-center rounded-full bg-forest-900 font-display text-sm font-bold text-gold-400">{{ collect(explode(' ', $testimonial['name']))->map(fn ($part) => mb_substr($part, 0, 1))->join('') }}</span>
                            <span>
                                <span class="block text-sm font-semibold text-forest-900">{{ $testimonial['name'] }}</span>
                                <span class="block text-xs text-forest-800/60">{{ $testimonial['origin'] }}</span>
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- HOURS & LOCATION --}}
    <section class="relative isolate overflow-hidden py-24 sm:py-28">
        <img src="{{ asset('images/site/reservation.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover" loading="lazy">
        <div class="absolute inset-0 -z-10 bg-forest-950/90"></div>
        <div class="container-royal grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-1">
                <x-site.section-heading eyebrow="Nous rendre visite" title="Horaires &" highlight="accès" />
                <a href="{{ route('reservation.create') }}" class="btn-gold reveal mt-8"><x-icon name="calendar" class="size-4" /> Réserver une table</a>
            </div>
            <div class="glass-card reveal p-8">
                <span class="grid size-12 place-items-center rounded-2xl bg-gold-500/10 text-gold-400"><x-icon name="clock" class="size-6" /></span>
                <h3 class="mt-5 font-display text-2xl font-semibold text-beige-50">Heures d'ouverture</h3>
                <dl class="mt-5 space-y-4 text-sm">
                    <div class="flex justify-between gap-4 border-b border-white/8 pb-3"><dt class="text-beige-300/70">Lundi – Jeudi</dt><dd class="text-right text-beige-50">{{ $settings['hours_weekdays'] }}</dd></div>
                    <div class="flex justify-between gap-4 border-b border-white/8 pb-3"><dt class="text-beige-300/70">Vendredi – Dimanche</dt><dd class="text-right text-beige-50">{{ $settings['hours_weekend'] }}</dd></div>
                    @if (filled($settings['closed_note']))<div class="text-gold-400">{{ $settings['closed_note'] }}</div>@endif
                </dl>
            </div>
            <div class="glass-card reveal p-8" style="--reveal-delay: 120ms">
                <span class="grid size-12 place-items-center rounded-2xl bg-gold-500/10 text-gold-400"><x-icon name="map-pin" class="size-6" /></span>
                <h3 class="mt-5 font-display text-2xl font-semibold text-beige-50">Adresse & contact</h3>
                <ul class="mt-5 space-y-3 text-sm text-beige-200/80">
                    <li>{{ $settings['address'] }}<br>{{ $settings['city'] }}</li>
                    <li><a href="tel:{{ preg_replace('/\s+/', '', $settings['phone']) }}" class="transition hover:text-gold-400">{{ $settings['phone'] }}</a></li>
                    <li><a href="mailto:{{ $settings['email'] }}" class="transition hover:text-gold-400">{{ $settings['email'] }}</a></li>
                </ul>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($settings['map_query']) }}" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-gold-400 transition hover:gap-3">Itinéraire <x-icon name="arrow-right" class="size-4" /></a>
            </div>
        </div>
    </section>
</x-layouts.site>
