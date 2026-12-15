<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Dish;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dish>
 */
class DishFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => ucfirst(fake()->unique()->words(3, true)),
            'description' => fake()->sentence(12),
            'price' => fake()->numberBetween(40, 400),
            'image' => 'images/dishes/tajine-agneau.jpg',
            'is_featured' => false,
            'is_available' => true,
        ];
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }
}
