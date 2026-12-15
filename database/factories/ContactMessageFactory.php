<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-2 months', 'now');

        return [
            'name' => fake('fr_FR')->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->optional()->numerify('+212 6 ## ## ## ##'),
            'subject' => fake()->randomElement([
                'Privatisation pour un mariage',
                'Événement d\'entreprise',
                'Allergies alimentaires',
                'Félicitations au chef',
                'Carte cadeau',
            ]),
            'message' => fake('fr_FR')->paragraphs(2, true),
            'read_at' => $createdAt,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    public function unread(): static
    {
        return $this->state(['read_at' => null, 'created_at' => now()->subHours(fake()->numberBetween(1, 72))]);
    }
}
