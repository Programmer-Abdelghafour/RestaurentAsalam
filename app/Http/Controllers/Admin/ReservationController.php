<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateReservationStatusRequest;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'statut' => ['nullable', Rule::enum(ReservationStatus::class)],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'periode' => ['nullable', Rule::in(['a-venir', 'passees'])],
        ]);

        $reservations = Reservation::query()
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($q) => $q
                ->where('full_name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('reference', 'like', "%{$term}%")))
            ->when($filters['statut'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['date'] ?? null, fn ($q, $date) => $q->whereDate('reservation_date', $date))
            ->when(($filters['periode'] ?? null) === 'a-venir', fn ($q) => $q->upcoming())
            ->when(($filters['periode'] ?? null) === 'passees', fn ($q) => $q->whereDate('reservation_date', '<', today()))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Reservation::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.reservations.index', [
            'reservations' => $reservations,
            'filters' => $filters,
            'counts' => $counts,
            'statuses' => ReservationStatus::cases(),
        ]);
    }

    public function show(Reservation $reservation): View
    {
        return view('admin.reservations.show', [
            'reservation' => $reservation,
            'statuses' => ReservationStatus::cases(),
        ]);
    }

    public function updateStatus(UpdateReservationStatusRequest $request, Reservation $reservation): RedirectResponse
    {
        $status = $request->status();
        $reservation->transitionTo($status, $request->validated('admin_note'));

        return back()->with('success', "Réservation {$reservation->reference} : {$status->label()}.");
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()->route('admin.reservations.index')->with('success', "Réservation {$reservation->reference} supprimée.");
    }
}
