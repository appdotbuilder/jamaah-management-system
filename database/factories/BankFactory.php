<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bank>
 */
class BankFactory extends Factory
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
                'Bank Mandiri',
                'Bank BCA', 
                'Bank BNI',
                'Bank BRI',
                'Bank Syariah Indonesia'
            ]),
            'code' => fake()->unique()->regexify('[A-Z]{4}'),
        ];
    }
}