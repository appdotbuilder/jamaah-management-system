<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Supplier>
 */
class SupplierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'category' => fake()->randomElement(['Hotel', 'Transportation', 'Food', 'Guide']),
            'city' => fake()->city(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->optional(0.7)->email(),
            'address' => fake()->optional(0.8)->address(),
        ];
    }
}