<x-layouts.admin :title="'Réservation '.$reservation->reference" :subtitle="'Reçue le '.$reservation->created_at->translatedFormat('d F Y à H:i')">
    <a href="{{ route('admin.reservations.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm text-beige-300/70 hover:text-gold-400"><x-icon name="arrow-left" class="size-4" /> Retour aux réservations</a>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="admin-card p-6 sm:p-8 xl:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="grid size-14 place-items-center rounded-2xl bg-gold-500 font-display text-xl font-bold text-forest-950">{{ mb_strtoupper(mb_substr($reservation->full_name, 0, 1)) }}</span>
                    <div>
                        <h2 class="font-display text-2xl font-bold text-beige-50">{{ $reservation->full_name }}</h2>
                        <p class="text-sm text-beige-300/60">{{ $reservation->reference }}</p>
                    </div>
                </div>
                <x-admin.status-badge :status="$reservation->status" class="text-sm" />
            </div>

            <dl class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach ([
                    ['calendar', 'Date', ucfirst($reservation->reservation_date->translatedFormat('l j F Y'))],
                    ['clock', 'Heure', $reservation->time_label],
                    ['users', 'Convives', $reservation->guests.' '.Str::plural('personne', $reservation->guests)],
                    ['phone', 'Téléphone', $reservation->phone],
                    ['mail', 'E-mail', $reservation->email],
                    ['refresh', 'Traitée', $reservation->handled_at?->translatedFormat('d M Y à H:i') ?? 'Pas encore'],
                ] as [$icon, $label, $value])
                    <div class="flex items-center gap-3 rounded-xl border border-white/5 bg-forest-950/40 p-4">
                        <x-icon :name="$icon" class="size-5 shrink-0 text-gold-400" />
                        <div class="min-w-0"><dt class="text-xs text-beige-300/60">{{ $label }}</dt><dd class="truncate font-semibold text-beige-50">{{ $value }}</dd></div>
                    </div>
                @endforeach
            </dl>

            <div class="mt-6 rounded-xl border border-white/5 bg-forest-950/40 p-5">
                <p class="text-xs font-semibold tracking-wider text-gold-500 uppercase">Demandes particulières</p>
                <p class="mt-2 text-sm leading-relaxed whitespace-pre-line text-beige-200">{{ $reservation->special_requests ?: 'Aucune demande particulière.' }}</p>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="tel:{{ preg_replace('/\s+/', '', $reservation->phone) }}" class="btn-ghost px-4 py-2 text-sm"><x-icon name="phone" class="size-4" /> Appeler</a>
                <a href="mailto:{{ $reservation->email }}?subject={{ rawurlencode('Votre réservation '.$reservation->reference.' — '.$settings['name']) }}" class="btn-ghost px-4 py-2 text-sm"><x-icon name="mail" class="size-4" /> Envoyer un e-mail</a>
            </div>
        </div>

        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}" class="admin-card space-y-4 p-6">
                @csrf @method('PATCH')
                <h3 class="font-display text-lg font-semibold text-beige-50">Mettre à jour le statut</h3>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($statuses as $status)
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="{{ $status->value }}" class="peer sr-only" @checked(old('status', $reservation->status->value) === $status->value)>
                            <span class="flex items-center justify-center rounded-xl border border-white/10 px-3 py-2.5 text-sm font-semibold text-beige-200 transition peer-checked:border-gold-500 peer-checked:bg-gold-500/10 peer-checked:text-gold-400 peer-focus-visible:ring-2 peer-focus-visible:ring-gold-400">{{ $status->label() }}</span>
                        </label>
                    @endforeach
                </div>
                @error('status')<p class="text-xs text-red-300">{{ $message }}</p>@enderror
                <x-admin.field name="admin_note" label="Note interne" type="textarea" :value="$reservation->admin_note" rows="3" maxlength="1000" placeholder="Table en terrasse, client VIP…" />
                <button type="submit" class="btn-gold w-full py-2.5 text-sm" data-loading-text="Mise à jour…"><x-icon name="check" class="size-4" /> Enregistrer</button>
            </form>

            <div class="admin-card p-6">
                <h3 class="font-display text-lg font-semibold text-beige-50">Actions rapides</h3>
                <div class="mt-4"><x-admin.reservation-actions :reservation="$reservation" /></div>
                <form method="POST" action="{{ route('admin.reservations.destroy', $reservation) }}" class="mt-5 border-t border-white/5 pt-5" data-confirm="Supprimer définitivement la réservation {{ $reservation->reference }} ?">
                    @csrf @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 text-sm font-semibold text-red-300 hover:text-red-200"><x-icon name="trash" class="size-4" /> Supprimer la réservation</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
