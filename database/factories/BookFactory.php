<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        $quantity = $this->faker->numberBetween(1, 10);

        return [
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name(),
            'category' => $this->faker->randomElement(['Fiction', 'Non-Fiction', 'Technology', 'History', 'Science']),
            'total_quantity' => $quantity,
            'available_quantity' => $quantity,
            'status' => 'available',
        ];
    }
}
