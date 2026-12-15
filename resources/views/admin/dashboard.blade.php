<x-layouts.admin title="Tableau de bord" :subtitle="'Bonjour '.auth()->user()->name.', voici l\'activité de '.$settings['name'].'.'">
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card label="Réservations totales" :value="number_format($stats['reservations']['value'], 0, ',', ' ')" icon="calendar" :trend="$stats['reservations']['trend']" :href="route('admin.reservations.index')" />
        <x-admin.stat-card label="En attente" :value="$stats['pending']['value']" icon="clock" :trend="$stats['pending']['trend']" :href="route('admin.reservations.index', ['statut' => 'pending'])" />
        <x-admin.stat-card label="Convives confirmés" :value="number_format($stats['guests']['value'], 0, ',', ' ')" icon="users" :trend="$stats['guests']['trend']" />
        <x-admin.stat-card label="Plats disponibles" :value="$stats['dishes']['value']" icon="utensils" :trend="$stats['dishes']['trend']" :href="route('admin.dishes.index')" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="admin-card p-6 xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-lg font-semibold text-beige-50">Aperçu des réservations</h2>
                    <div class="mt-2 flex items-center gap-4 text-xs text-beige-300/70">
                        <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-gold-500"></span> Réservations</span>
                        <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-emerald-600"></span> Convives</span>
                    </div>
                </div>
                <div class="flex rounded-xl border border-white/10 p-1 text-xs">
                    @foreach ([3, 6, 12] as $months)
                        <a href="{{ route('admin.dashboard', ['mois' => $months]) }}" @class(['rounded-lg px-3 py-1.5 font-semibold transition', 'bg-gold-500 text-forest-950' => $range === $months, 'text-beige-300 hover:text-beige-50' => $range !== $months])>{{ $months }} mois</a>
                    @endforeach
                </div>
            </div>
            <div class="mt-6 h-72" data-chart='@json($chart)'></div>
        </section>

        <section class="admin-card p-6">
            <h2 class="font-display text-lg font-semibold text-beige-50">Statut des réservations</h2>
            @php
                $total = max(1, collect($statusBreakdown)->sum('count'));
                $offset = 0;
                $circumference = 2 * M_PI * 15.915;
            @endphp
            <div class="relative mx-auto mt-6 size-44">
                <svg viewBox="0 0 36 36" class="size-full -rotate-90" role="img" aria-label="Répartition des statuts">
                    <circle cx="18" cy="18" r="15.915" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="3.5" />
                    @foreach ($statusBreakdown as $item)
                        @php $length = $item['count'] / $total * 100; @endphp
                        <circle cx="18" cy="18" r="15.915" fill="none" stroke="{{ $item['status']->chartColor() }}" stroke-width="3.5" stroke-dasharray="{{ $length }} {{ 100 - $length }}" stroke-dashoffset="{{ -$offset }}" />
                        @php $offset += $length; @endphp
                    @endforeach
                </svg>
                <div class="absolute inset-0 grid place-items-center text-center">
                    <div><p class="font-display text-3xl font-bold text-beige-50">{{ collect($statusBreakdown)->sum('count') }}</p><p class="text-xs text-beige-300/60">au total</p></div>
                </div>
            </div>
            <ul class="mt-6 space-y-3">
                @foreach ($statusBreakdown as $item)
                    <li>
                        <a href="{{ route('admin.reservations.index', ['statut' => $item['status']->value]) }}" class="flex items-center justify-between rounded-lg px-2 py-1.5 text-sm transition hover:bg-white/5">
                            <span class="flex items-center gap-2 text-beige-200"><span class="size-2.5 rounded-full" style="background: {{ $item['status']->chartColor() }}"></span>{{ $item['status']->label() }}</span>
                            <span class="font-semibold text-beige-50">{{ $item['count'] }} <span class="text-xs font-normal text-beige-300/50">({{ $item['percent'] }}%)</span></span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="admin-card overflow-hidden xl:col-span-2">
            <div class="flex items-center justify-between p-6 pb-4">
                <h2 class="font-display text-lg font-semibold text-beige-50">Dernières réservations</h2>
                <a href="{{ route('admin.reservations.index') }}" class="text-sm font-semibold text-gold-400 hover:text-gold-300">Voir tout</a>
            </div>
            <div class="overflow-x-auto">
                <table class="admin-table w-full">
                    <thead><tr><th>Client</th><th>Date</th><th>Heure</th><th>Convives</th><th>Statut</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($latestReservations as $reservation)
                            <tr>
                                <td><a href="{{ route('admin.reservations.show', $reservation) }}" class="font-semibold text-beige-50 hover:text-gold-400">{{ $reservation->full_name }}</a><span class="block text-xs text-beige-300/50">{{ $reservation->reference }}</span></td>
                                <td>{{ $reservation->reservation_date->translatedFormat('d M Y') }}</td>
                                <td>{{ $reservation->time_label }}</td>
                                <td>{{ $reservation->guests }}</td>
                                <td><x-admin.status-badge :status="$reservation->status" /></td>
                                <td class="text-right"><x-admin.reservation-actions :reservation="$reservation" compact /></td>
                            </tr>
                        @empty
                            <x-admin.empty title="Aucune réservation pour le moment" icon="calendar" colspan="6" />
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="space-y-6">
            <section class="admin-card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-semibold text-beige-50">Aujourd'hui</h2>
                    <span class="rounded-full bg-gold-500/10 px-2.5 py-1 text-xs font-semibold text-gold-400">{{ $todayReservations->count() }} tables · {{ $todayReservations->sum('guests') }} couverts</span>
                </div>
                <ul class="mt-4 space-y-2">
                    @forelse ($todayReservations->take(6) as $reservation)
                        <li><a href="{{ route('admin.reservations.show', $reservation) }}" class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-white/5">
                            <span class="grid h-10 w-14 place-items-center rounded-lg bg-forest-950 text-sm font-bold text-gold-400">{{ $reservation->time_label }}</span>
                            <span class="min-w-0 flex-1"><span class="block truncate text-sm font-semibold text-beige-50">{{ $reservation->full_name }}</span><span class="text-xs text-beige-300/60">{{ $reservation->guests }} pers.</span></span>
                            <x-admin.status-badge :status="$reservation->status" />
                        </a></li>
                    @empty
                        <li class="py-6 text-center text-sm text-beige-300/60">Aucune réservation aujourd'hui.</li>
                    @endforelse
                </ul>
            </section>

            <section class="admin-card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-semibold text-beige-50">Messages récents</h2>
                    @if ($stats['messages'])<span class="rounded-full bg-gold-500 px-2 py-0.5 text-xs font-bold text-forest-950">{{ $stats['messages'] }} non lus</span>@endif
                </div>
                <ul class="mt-4 space-y-1">
                    @forelse ($latestMessages->take(4) as $message)
                        <li><a href="{{ route('admin.messages.show', $message) }}" class="flex gap-3 rounded-xl p-2 transition hover:bg-white/5">
                            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-forest-800 text-sm font-bold text-gold-400">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center justify-between gap-2"><span @class(['truncate text-sm', 'font-bold text-beige-50' => ! $message->isRead(), 'text-beige-200' => $message->isRead()])>{{ $message->name }}</span><span class="shrink-0 text-[11px] text-beige-300/50">{{ $message->created_at->diffForHumans(short: true) }}</span></span>
                                <span class="block truncate text-xs text-beige-300/60">{{ $message->subject }}</span>
                            </span>
                        </a></li>
                    @empty
                        <li class="py-6 text-center text-sm text-beige-300/60">Aucun message.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-3">
        <a href="{{ route('admin.dishes.create') }}" class="admin-card flex items-center gap-4 p-5 transition hover:border-gold-500/40"><span class="grid size-11 place-items-center rounded-xl bg-gold-500 text-forest-950"><x-icon name="plus" class="size-5" /></span><span><span class="block font-semibold text-beige-50">Ajouter un plat</span><span class="text-xs text-beige-300/60">Enrichir la carte</span></span></a>
        <a href="{{ route('admin.messages.index') }}" class="admin-card flex items-center gap-4 p-5 transition hover:border-gold-500/40"><span class="grid size-11 place-items-center rounded-xl bg-gold-500/10 text-gold-400"><x-icon name="message" class="size-5" /></span><span><span class="block font-semibold text-beige-50">{{ $stats['messages'] }} message(s) non lu(s)</span><span class="text-xs text-beige-300/60">Boîte de réception</span></span></a>
        <a href="{{ route('admin.subscribers.index') }}" class="admin-card flex items-center gap-4 p-5 transition hover:border-gold-500/40"><span class="grid size-11 place-items-center rounded-xl bg-gold-500/10 text-gold-400"><x-icon name="newspaper" class="size-5" /></span><span><span class="block font-semibold text-beige-50">{{ $stats['subscribers'] }} abonné(s)</span><span class="text-xs text-beige-300/60">Newsletter</span></span></a>
    </div>
</x-layouts.admin>
