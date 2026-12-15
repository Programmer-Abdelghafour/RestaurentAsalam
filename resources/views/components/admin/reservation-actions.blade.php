@props(['reservation', 'compact' => false])
@php use App\Enums\ReservationStatus; @endphp
<div class="inline-flex items-center gap-1.5">
    @if ($reservation->status !== ReservationStatus::Confirmed)
        <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="confirmed">
            <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-emerald-500/10 px-2.5 py-1.5 text-xs font-semibold text-emerald-400 ring-1 ring-emerald-500/30 transition hover:bg-emerald-500 hover:text-forest-950" title="Confirmer"><x-icon name="check" class="size-3.5" />@unless ($compact) Confirmer @endunless</button>
        </form>
    @endif
    @if (! in_array($reservation->status, [ReservationStatus::Rejected, ReservationStatus::Cancelled], true))
        <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}" data-confirm="Refuser la réservation {{ $reservation->reference }} ?">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="rejected">
            <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-red-500/10 px-2.5 py-1.5 text-xs font-semibold text-red-300 ring-1 ring-red-500/30 transition hover:bg-red-500 hover:text-white" title="Refuser"><x-icon name="x" class="size-3.5" />@unless ($compact) Refuser @endunless</button>
        </form>
    @endif
    @if ($compact)
        <a href="{{ route('admin.reservations.show', $reservation) }}" class="grid size-7 place-items-center rounded-lg text-beige-300 ring-1 ring-white/10 transition hover:text-gold-400" title="Détails"><x-icon name="eye" class="size-3.5" /></a>
    @endif
</div>
