<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreReservationRequest;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function create(): View
    {
        $config = config('restaurant.reservation');

        return view('site.reservation', [
            'timeSlots' => $config['time_slots'],
            'minGuests' => $config['min_guests'],
            'maxGuests' => $config['max_guests'],
            'minDate' => today()->toDateString(),
            'maxDate' => today()->addDays($config['max_days_ahead'])->toDateString(),
        ]);
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $reservation = Reservation::create($request->validated());

        return redirect()
            ->route('reservation.create')
            ->with('reservation_confirmed', [
                'reference' => $reservation->reference,
                'name' => $reservation->full_name,
                'date' => $reservation->reservation_date->translatedFormat('l j F Y'),
                'time' => $reservation->time_label,
                'guests' => $reservation->guests,
                'email' => $reservation->email,
            ]);
    }
}
