<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Hotel Bintang 5',
                'Bus AC',
                'Makan 3x Sehari',
                'Guide Berpengalaman',
                'Ziarah Lengkap'
            ]),
            'description' => fake()->sentence(),
        ];
    }
}