<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventory>
 */
class InventoryFactory extends Factory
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
                'Kain Ihram',
                'Mukena Umroh',
                'Tas Travel',
                'Sandal Umroh',
                'Buku Panduan'
            ]),
            'category' => fake()->randomElement(['Pakaian', 'Aksesoris', 'Edukasi']),
            'stock' => fake()->numberBetween(0, 200),
            'unit_price' => fake()->numberBetween(50000, 500000),
            'unit' => fake()->randomElement(['pcs', 'set', 'pasang']),
        ];
    }
}