<?php

namespace Database\Factories;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    public function definition(): array
    {
        $slots = Arr::flatten(config('restaurant.reservation.time_slots'));
        $createdAt = fake()->dateTimeBetween('-7 months', 'now');

        return [
            'full_name' => fake('fr_FR')->name(),
            'phone' => '+212 6 '.fake()->numerify('## ## ## ##'),
            'email' => fake()->unique()->safeEmail(),
            'reservation_date' => (clone $createdAt)->modify('+'.fake()->numberBetween(1, 10).' days')->format('Y-m-d'),
            'reservation_time' => fake()->randomElement($slots),
            'guests' => fake()->numberBetween(1, 8),
            'special_requests' => fake()->optional(0.4)->randomElement([
                'Table en terrasse si possible.',
                'Anniversaire — une bougie sur le dessert svp.',
                'Allergie aux fruits à coque.',
                'Chaise haute pour bébé.',
                'Demande en mariage, discrétion appréciée !',
            ]),
            'status' => fake()->randomElement([
                ReservationStatus::Confirmed, ReservationStatus::Confirmed, ReservationStatus::Confirmed,
                ReservationStatus::Pending, ReservationStatus::Rejected, ReservationStatus::Cancelled,
            ]),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => ReservationStatus::Pending]);
    }

    public function upcoming(): static
    {
        return $this->state(fn () => [
            'status' => ReservationStatus::Pending,
            'reservation_date' => now()->addDays(fake()->numberBetween(1, 14))->format('Y-m-d'),
            'created_at' => now()->subHours(fake()->numberBetween(1, 48)),
        ]);
    }
}
