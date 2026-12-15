<x-layouts.site title="Contact" description="Contactez Le Goût Royal à Marrakech : téléphone, e-mail, adresse, horaires et plan d'accès.">
    <x-site.page-hero eyebrow="Contact" title="Parlons" highlight="ensemble" image="images/site/interior-dark.jpg">
        Une question, un événement privé ou une demande spéciale ? Notre équipe vous répond sous 24 heures.
    </x-site.page-hero>

    <section class="py-16 sm:py-24">
        <div class="container-royal">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['phone', 'Téléphone', $settings['phone'], 'tel:'.preg_replace('/\s+/', '', $settings['phone'])],
                    ['whatsapp', 'WhatsApp', $settings['whatsapp'], 'https://wa.me/'.preg_replace('/\D+/', '', $settings['whatsapp'])],
                    ['mail', 'E-mail', $settings['email'], 'mailto:'.$settings['email']],
                    ['map-pin', 'Adresse', $settings['address'].', '.$settings['city'], 'https://www.google.com/maps/search/?api=1&query='.urlencode($settings['map_query'])],
                ] as [$icon, $label, $value, $href])
                    <a href="{{ $href }}" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif class="group glass-card reveal flex items-start gap-4 p-6 transition-all duration-500 hover:-translate-y-1 hover:border-gold-500/40" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-gold-500/10 text-gold-400 transition group-hover:bg-gold-500 group-hover:text-forest-950"><x-icon :name="$icon" class="size-5" /></span>
                        <span><span class="block text-xs tracking-wider text-beige-300/60 uppercase">{{ $label }}</span><span class="mt-1 block text-sm font-semibold break-words text-beige-50">{{ $value }}</span></span>
                    </a>
                @endforeach
            </div>

            <div class="mt-12 grid gap-10 lg:grid-cols-12">
                <form method="POST" action="{{ route('contact.store') }}" class="glass-card reveal space-y-5 p-6 sm:p-10 lg:col-span-7" novalidate>
                    @csrf
                    <div>
                        <p class="eyebrow">Écrivez-nous</p>
                        <h2 class="mt-3 font-display text-3xl font-bold text-beige-50">Envoyer un message</h2>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-site.field name="name" label="Nom complet" icon="users" required autocomplete="name" placeholder="Votre nom" />
                        <x-site.field name="email" label="E-mail" type="email" icon="mail" required autocomplete="email" placeholder="vous@exemple.com" />
                        <x-site.field name="phone" label="Téléphone (optionnel)" type="tel" icon="phone" autocomplete="tel" placeholder="+212 6 00 00 00 00" />
                        <x-site.field name="subject" label="Sujet" icon="message" required placeholder="Événement privé, question…" />
                        <x-site.field name="message" label="Message" type="textarea" required class="sm:col-span-2" rows="6" maxlength="3000" placeholder="Comment pouvons-nous vous aider ?" />
                    </div>
                    <button type="submit" class="btn-gold w-full px-8 py-4 sm:w-auto" data-loading-text="Envoi…"><x-icon name="send" class="size-4" /> Envoyer le message</button>
                </form>

                <div class="space-y-6 lg:col-span-5">
                    <div class="glass-card reveal p-7" style="--reveal-delay: 120ms">
                        <h3 class="flex items-center gap-3 font-display text-xl font-semibold text-beige-50"><x-icon name="clock" class="size-5 text-gold-400" /> Horaires d'ouverture</h3>
                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between gap-4 border-b border-white/8 pb-3"><dt class="text-beige-300/70">Lundi – Jeudi</dt><dd class="text-right text-beige-50">{{ $settings['hours_weekdays'] }}</dd></div>
                            <div class="flex justify-between gap-4 border-b border-white/8 pb-3"><dt class="text-beige-300/70">Vendredi – Dimanche</dt><dd class="text-right text-beige-50">{{ $settings['hours_weekend'] }}</dd></div>
                        </dl>
                        @if (filled($settings['closed_note']))<p class="mt-4 text-sm text-gold-400">{{ $settings['closed_note'] }}</p>@endif
                    </div>
                    <div class="glass-card reveal p-7" style="--reveal-delay: 200ms">
                        <h3 class="font-display text-xl font-semibold text-beige-50">Suivez-nous</h3>
                        <p class="mt-2 text-sm text-beige-200/70">Coulisses, nouveautés et soirées à thème.</p>
                        <x-site.socials class="mt-5" size="size-11" />
                    </div>
                    <div class="reveal overflow-hidden rounded-3xl border border-white/8" style="--reveal-delay: 280ms">
                        <iframe title="Plan d'accès — {{ $settings['name'] }}" src="https://maps.google.com/maps?q={{ urlencode($settings['map_query']) }}&z=15&output=embed" class="h-72 w-full grayscale-[40%] invert-[90%] hue-rotate-180" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
