<footer class="relative overflow-hidden border-t border-white/5 bg-forest-950">
    <div class="absolute inset-0 bg-zellige opacity-60"></div>

    <section id="newsletter" class="relative scroll-mt-28">
        <div class="container-royal py-16">
            <div class="relative overflow-hidden rounded-[2rem] border border-gold-500/25 bg-linear-to-br from-forest-800 via-forest-900 to-forest-950 p-8 sm:p-12">
                <div class="absolute -top-24 -right-24 size-72 rounded-full bg-gold-500/15 blur-3xl"></div>
                <div class="relative grid items-center gap-8 lg:grid-cols-2">
                    <div>
                        <p class="eyebrow">Newsletter</p>
                        <h2 class="mt-4 font-display text-3xl font-bold text-beige-50 sm:text-4xl">Rejoignez le <span class="text-gold-400 italic">cercle Royal</span></h2>
                        <p class="mt-3 text-beige-200/75">Menus de saison, soirées privées et invitations exclusives, directement dans votre boîte mail.</p>
                    </div>
                    <div>
                        @if (session('newsletter_success'))
                            <div class="flex items-start gap-3 rounded-2xl border border-forest-400/40 bg-forest-400/10 p-5 text-forest-100" role="status">
                                <x-icon name="check-circle" class="mt-0.5 size-5 shrink-0 text-forest-300" />
                                <p class="text-sm">{{ session('newsletter_success') }}</p>
                            </div>
                        @else
                            <form method="POST" action="{{ route('newsletter.store') }}" class="flex flex-col gap-3 sm:flex-row" novalidate>
                                @csrf
                                <label for="newsletter-email" class="sr-only">Adresse e-mail</label>
                                <input id="newsletter-email" type="email" name="email" value="{{ old('email') }}" required placeholder="Votre adresse e-mail" class="field-input flex-1 rounded-full px-6 py-3.5" autocomplete="email">
                                <button type="submit" class="btn-gold py-3.5" data-loading-text="Inscription…">S'inscrire <x-icon name="send" class="size-4" /></button>
                            </form>
                            @error('email', 'newsletter')
                                <p class="field-error mt-3 pl-4"><x-icon name="alert" class="size-3.5" /> {{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="relative container-royal grid gap-12 pt-4 pb-12 sm:grid-cols-2 lg:grid-cols-4">
        <div class="space-y-5">
            <x-site.logo />
            <p class="text-sm leading-relaxed text-beige-200/65">{{ $settings['tagline'] }}. Une table d'exception au cœur de Marrakech, où chaque repas devient un souvenir.</p>
            <x-site.socials />
        </div>

        <div>
            <h3 class="font-display text-lg font-semibold text-beige-50">Navigation</h3>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach ([['Accueil', route('home')], ['Notre menu', route('menu')], ['Réserver une table', route('reservation.create')], ['À propos', route('home').'#about'], ['Contact', route('contact')]] as [$label, $url])
                    <li><a href="{{ $url }}" class="group inline-flex items-center gap-2 text-beige-200/70 transition hover:text-gold-400"><span class="h-px w-3 bg-gold-500/50 transition-all group-hover:w-5"></span>{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="font-display text-lg font-semibold text-beige-50">Horaires</h3>
            <ul class="mt-5 space-y-3 text-sm text-beige-200/70">
                <li><span class="block text-xs tracking-wider text-gold-500 uppercase">Lundi – Jeudi</span>{{ $settings['hours_weekdays'] }}</li>
                <li><span class="block text-xs tracking-wider text-gold-500 uppercase">Vendredi – Dimanche</span>{{ $settings['hours_weekend'] }}</li>
                @if (filled($settings['closed_note']))
                    <li class="text-beige-300">{{ $settings['closed_note'] }}</li>
                @endif
            </ul>
        </div>

        <div>
            <h3 class="font-display text-lg font-semibold text-beige-50">Contact</h3>
            <ul class="mt-5 space-y-4 text-sm text-beige-200/70">
                <li class="flex gap-3"><x-icon name="map-pin" class="size-4 shrink-0 text-gold-400" /><span>{{ $settings['address'] }}<br>{{ $settings['city'] }}</span></li>
                <li><a href="tel:{{ preg_replace('/\s+/', '', $settings['phone']) }}" class="flex gap-3 transition hover:text-gold-400"><x-icon name="phone" class="size-4 shrink-0 text-gold-400" />{{ $settings['phone'] }}</a></li>
                <li><a href="mailto:{{ $settings['email'] }}" class="flex gap-3 transition hover:text-gold-400"><x-icon name="mail" class="size-4 shrink-0 text-gold-400" />{{ $settings['email'] }}</a></li>
            </ul>
        </div>
    </div>

    <div class="relative border-t border-white/5">
        <div class="container-royal flex flex-col items-center justify-between gap-3 py-6 text-xs text-beige-300/60 sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ $settings['name'] }}. Tous droits réservés.</p>
            <p class="flex items-center gap-1.5">Fait avec <x-icon name="heart" class="size-3.5 fill-gold-500 text-gold-500" /> à Marrakech</p>
        </div>
    </div>
</footer>
