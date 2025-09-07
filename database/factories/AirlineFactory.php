<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Airline>
 */
class AirlineFactory extends Factory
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
                'Garuda Indonesia',
                'Lion Air', 
                'Citilink',
                'Batik Air',
                'Sriwijaya Air',
                'Wings Air'
            ]),
            'code' => fake()->unique()->regexify('[A-Z]{2}'),
        ];
    }
}