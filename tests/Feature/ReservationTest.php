<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'reservation_date' => today()->addDays(3)->toDateString(),
            'reservation_time' => '20:00',
            'guests' => 4,
            'full_name' => 'Sofia Benjelloun',
            'phone' => '+212 6 61 23 45 67',
            'email' => 'sofia@example.com',
            'special_requests' => 'Anniversaire',
        ], $overrides);
    }

    public function test_customer_can_book_a_table(): void
    {
        $this->post(route('reservation.store'), $this->payload())
            ->assertRedirect(route('reservation.create'))
            ->assertSessionHas('reservation_confirmed');

        $reservation = Reservation::sole();
        $this->assertSame(ReservationStatus::Pending, $reservation->status);
        $this->assertMatchesRegularExpression('/^GR-[A-Z0-9]{6}$/', $reservation->reference);

        $this->get(route('reservation.create'))->assertSee($reservation->reference)->assertSee('Merci Sofia');
    }

    public function test_past_dates_and_invalid_slots_are_rejected(): void
    {
        $this->post(route('reservation.store'), $this->payload([
            'reservation_date' => today()->subDay()->toDateString(),
            'reservation_time' => '17:00',
            'guests' => 40,
            'email' => 'not-an-email',
            'phone' => 'abc',
        ]))->assertSessionHasErrors(['reservation_date', 'reservation_time', 'guests', 'email', 'phone']);

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_dates_too_far_ahead_are_rejected(): void
    {
        $this->post(route('reservation.store'), $this->payload([
            'reservation_date' => today()->addDays(120)->toDateString(),
        ]))->assertSessionHasErrors('reservation_date');
    }

    public function test_slots_less_than_an_hour_ahead_are_rejected(): void
    {
        Carbon::setTestNow(today()->setTime(19, 45));

        $this->post(route('reservation.store'), $this->payload([
            'reservation_date' => today()->toDateString(),
            'reservation_time' => '20:00',
        ]))->assertSessionHasErrors('reservation_time');

        Carbon::setTestNow();
    }
}
