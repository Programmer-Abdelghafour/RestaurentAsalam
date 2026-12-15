<x-layouts.admin title="Réservations" subtitle="Confirmez, refusez et suivez les demandes de table.">
    <div class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('admin.reservations.index') }}" @class(['rounded-full px-4 py-2 text-sm font-semibold transition', 'bg-gold-500 text-forest-950' => empty($filters['statut']), 'bg-white/5 text-beige-200 hover:bg-white/10' => ! empty($filters['statut'])])>Toutes <span class="ml-1 opacity-70">{{ $counts->sum() }}</span></a>
        @foreach ($statuses as $status)
            <a href="{{ route('admin.reservations.index', ['statut' => $status->value] + \Illuminate\Support\Arr::except($filters, ['statut'])) }}" @class(['rounded-full px-4 py-2 text-sm font-semibold transition', 'bg-gold-500 text-forest-950' => ($filters['statut'] ?? null) === $status->value, 'bg-white/5 text-beige-200 hover:bg-white/10' => ($filters['statut'] ?? null) !== $status->value])>{{ $status->label() }} <span class="ml-1 opacity-70">{{ $counts[$status->value] ?? 0 }}</span></a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.reservations.index') }}" class="mb-6 flex flex-wrap gap-3" data-auto-submit>
        @if (! empty($filters['statut']))<input type="hidden" name="statut" value="{{ $filters['statut'] }}">@endif
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-beige-300/50" />
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nom, e-mail, téléphone, référence…" class="admin-input w-72 pl-10" aria-label="Rechercher">
        </div>
        <input type="date" name="date" value="{{ $filters['date'] ?? '' }}" class="admin-input w-auto" aria-label="Date">
        <select name="periode" class="admin-input w-auto" aria-label="Période">
            <option value="">Toutes les dates</option>
            <option value="a-venir" @selected(($filters['periode'] ?? null) === 'a-venir')>À venir</option>
            <option value="passees" @selected(($filters['periode'] ?? null) === 'passees')>Passées</option>
        </select>
        <button type="submit" class="btn-ghost px-4 py-2 text-sm"><x-icon name="filter" class="size-4" /> Filtrer</button>
        @if (array_filter($filters))
            <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center gap-1 px-2 text-sm text-beige-300/70 hover:text-gold-400"><x-icon name="x" class="size-4" /> Réinitialiser</a>
        @endif
    </form>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead><tr><th>Référence</th><th>Client</th><th>Date & heure</th><th>Convives</th><th>Statut</th><th>Reçue</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($reservations as $reservation)
                        <tr>
                            <td><a href="{{ route('admin.reservations.show', $reservation) }}" class="font-mono text-xs font-semibold text-gold-400 hover:underline">{{ $reservation->reference }}</a></td>
                            <td><p class="font-semibold text-beige-50">{{ $reservation->full_name }}</p><p class="text-xs text-beige-300/50">{{ $reservation->phone }}</p></td>
                            <td>{{ $reservation->reservation_date->translatedFormat('D d M Y') }}<span class="block text-xs text-beige-300/50">{{ $reservation->time_label }}</span></td>
                            <td><span class="inline-flex items-center gap-1"><x-icon name="users" class="size-3.5 text-gold-500" /> {{ $reservation->guests }}</span></td>
                            <td><x-admin.status-badge :status="$reservation->status" /></td>
                            <td class="text-xs text-beige-300/60">{{ $reservation->created_at->diffForHumans() }}</td>
                            <td class="text-right"><x-admin.reservation-actions :reservation="$reservation" compact /></td>
                        </tr>
                    @empty
                        <x-admin.empty title="Aucune réservation trouvée" icon="calendar" colspan="7">Essayez d'autres filtres.</x-admin.empty>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($reservations->hasPages())<div class="border-t border-white/5 p-4">{{ $reservations->links() }}</div>@endif
    </div>
</x-layouts.admin>
