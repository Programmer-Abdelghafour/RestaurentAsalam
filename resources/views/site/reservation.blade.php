<x-layouts.site title="Réserver une table" description="Réservez votre table au Goût Royal, restaurant gastronomique français & marocain à Marrakech.">
    <x-site.page-hero eyebrow="Réservation" title="Réserver" highlight="une table" image="images/site/reservation.jpg">
        Choisissez votre date, votre horaire et laissez-nous préparer une soirée inoubliable.
    </x-site.page-hero>

    <section class="py-16 sm:py-24">
        <div class="container-royal grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-8">
                @if ($confirmation = session('reservation_confirmed'))
                    <div class="glass-card reveal p-8 text-center sm:p-12" role="status" data-reservation-success>
                        <span class="mx-auto grid size-20 place-items-center rounded-full bg-gold-500 text-forest-950 shadow-gold"><x-icon name="check" class="size-10" stroke="2.5" /></span>
                        <p class="script-title mt-6 text-4xl text-gold-400">Merci {{ Str::before($confirmation['name'], ' ') }} !</p>
                        <h2 class="mt-2 font-display text-3xl font-bold text-beige-50">Votre demande de réservation est enregistrée</h2>
                        <p class="mx-auto mt-4 max-w-lg text-beige-200/75">Notre équipe va confirmer votre table très rapidement. Un récapitulatif sera envoyé à <strong class="text-beige-50">{{ $confirmation['email'] }}</strong>.</p>
                        <dl class="mx-auto mt-8 grid max-w-xl gap-4 text-left sm:grid-cols-2">
                            @foreach ([['Référence', $confirmation['reference'], 'sparkles'], ['Date', Str::ucfirst($confirmation['date']), 'calendar'], ['Heure', $confirmation['time'], 'clock'], ['Convives', $confirmation['guests'].' '.Str::plural('personne', $confirmation['guests']), 'users']] as [$label, $value, $icon])
                                <div class="flex items-center gap-3 rounded-2xl border border-white/8 bg-forest-950/50 p-4">
                                    <x-icon :name="$icon" class="size-5 text-gold-400" />
                                    <div><dt class="text-xs text-beige-300/60">{{ $label }}</dt><dd class="font-semibold text-beige-50">{{ $value }}</dd></div>
                                </div>
                            @endforeach
                        </dl>
                        <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row">
                            <a href="{{ route('menu') }}" class="btn-gold">Découvrir le menu <x-icon name="arrow-right" class="size-4" /></a>
                            <a href="{{ route('reservation.create') }}" class="btn-outline">Nouvelle réservation</a>
                        </div>
                    </div>
                @else
                    <form method="POST" action="{{ route('reservation.store') }}" class="glass-card reveal space-y-8 p-6 sm:p-10" data-reservation-form novalidate>
                        @csrf
                        @if ($errors->any())
                            <div class="flex items-start gap-3 rounded-2xl border border-red-400/30 bg-red-500/10 p-4 text-sm text-red-100" role="alert">
                                <x-icon name="alert" class="mt-0.5 size-5 shrink-0 text-red-300" />
                                <p>Merci de corriger les champs indiqués ci-dessous.</p>
                            </div>
                        @endif

                        <fieldset>
                            <legend class="flex items-center gap-3 font-display text-2xl font-semibold text-beige-50"><span class="grid size-9 place-items-center rounded-full bg-gold-500 text-sm font-bold text-forest-950">1</span> Votre table</legend>
                            <div class="mt-6 grid gap-5 sm:grid-cols-3">
                                <x-site.field name="reservation_date" label="Date" type="date" icon="calendar" required min="{{ $minDate }}" max="{{ $maxDate }}" data-reservation-date data-now="{{ now()->format('Y-m-d\TH:i:s') }}" />
                                <x-site.field name="guests" label="Convives" type="select" icon="users" required>
                                    @for ($i = $minGuests; $i <= $maxGuests; $i++)
                                        <option value="{{ $i }}" @selected((int) old('guests', 2) === $i)>{{ $i }} {{ Str::plural('personne', $i) }}</option>
                                    @endfor
                                </x-site.field>
                                <x-site.field name="reservation_time" label="Heure" type="select" icon="clock" required data-reservation-time>
                                    <option value="" disabled @selected(! old('reservation_time'))>Choisir</option>
                                    @foreach ($timeSlots as $service => $slots)
                                        <optgroup label="{{ $service }}">
                                            @foreach ($slots as $slot)
                                                <option value="{{ $slot }}" @selected(old('reservation_time') === $slot)>{{ str_replace(':', 'h', $slot) }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </x-site.field>
                            </div>
                            <p class="mt-3 text-xs text-beige-300/60" data-time-hint>Réservations possibles jusqu'à {{ config('restaurant.reservation.max_days_ahead') }} jours à l'avance, au moins une heure avant l'arrivée.</p>
                        </fieldset>

                        <fieldset>
                            <legend class="flex items-center gap-3 font-display text-2xl font-semibold text-beige-50"><span class="grid size-9 place-items-center rounded-full bg-gold-500 text-sm font-bold text-forest-950">2</span> Vos coordonnées</legend>
                            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                                <x-site.field name="full_name" label="Nom complet" icon="users" required autocomplete="name" placeholder="Ex. Sofia Benjelloun" class="sm:col-span-2" />
                                <x-site.field name="phone" label="Téléphone" type="tel" icon="phone" required autocomplete="tel" placeholder="+212 6 00 00 00 00" />
                                <x-site.field name="email" label="E-mail" type="email" icon="mail" required autocomplete="email" placeholder="vous@exemple.com" />
                                <x-site.field name="special_requests" label="Demandes particulières" type="textarea" class="sm:col-span-2" rows="4" maxlength="1000" placeholder="Allergies, anniversaire, table en terrasse…" />
                            </div>
                        </fieldset>

                        <div class="flex flex-col items-start justify-between gap-4 border-t border-white/8 pt-6 sm:flex-row sm:items-center">
                            <p class="flex items-center gap-2 text-xs text-beige-300/60"><x-icon name="lock" class="size-4 text-gold-500" /> Vos données restent strictement confidentielles.</p>
                            <button type="submit" class="btn-gold w-full px-8 py-4 sm:w-auto" data-loading-text="Envoi en cours…"><x-icon name="calendar-check" class="size-4" /> Confirmer la réservation</button>
                        </div>
                    </form>
                @endif
            </div>

            <aside class="space-y-6 lg:col-span-4">
                <div class="glass-card reveal overflow-hidden" style="--reveal-delay: 120ms">
                    <img src="{{ asset('images/site/interior.jpg') }}" alt="Salle du restaurant" class="aspect-[16/10] w-full object-cover" loading="lazy">
                    <div class="p-7">
                        <h3 class="font-display text-xl font-semibold text-beige-50">Informations pratiques</h3>
                        <ul class="mt-5 space-y-4 text-sm text-beige-200/80">
                            <li class="flex gap-3"><x-icon name="clock" class="size-5 shrink-0 text-gold-400" /><span><span class="block text-beige-50">Lun – Jeu</span>{{ $settings['hours_weekdays'] }}<span class="mt-2 block text-beige-50">Ven – Dim</span>{{ $settings['hours_weekend'] }}</span></li>
                            <li class="flex gap-3"><x-icon name="map-pin" class="size-5 shrink-0 text-gold-400" /><span>{{ $settings['address'] }}, {{ $settings['city'] }}</span></li>
                            <li class="flex gap-3"><x-icon name="sparkles" class="size-5 shrink-0 text-gold-400" /><span>Tenue élégante recommandée. Voiturier offert.</span></li>
                        </ul>
                    </div>
                </div>
                <div class="reveal rounded-3xl border border-gold-500/30 bg-linear-to-br from-gold-500/15 to-transparent p-7" style="--reveal-delay: 200ms">
                    <p class="font-display text-lg font-semibold text-beige-50">Groupe de plus de {{ $maxGuests }} personnes ?</p>
                    <p class="mt-2 text-sm text-beige-200/75">Privatisation, mariages et dîners d'affaires : contactez-nous directement.</p>
                    <a href="tel:{{ preg_replace('/\s+/', '', $settings['phone']) }}" class="mt-5 inline-flex items-center gap-2 font-semibold text-gold-400 transition hover:gap-3"><x-icon name="phone" class="size-4" /> {{ $settings['phone'] }}</a>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.site>
