<?php

namespace Database\Factories;

use App\Models\Airline;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package>
 */
class PackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['umroh', 'haji', 'wisata_religi']);
        $duration = match($type) {
            'umroh' => fake()->numberBetween(7, 14),
            'haji' => fake()->numberBetween(35, 45),
            'wisata_religi' => fake()->numberBetween(5, 10),
            default => fake()->numberBetween(7, 14),
        };
        
        $basePrice = match($type) {
            'umroh' => fake()->numberBetween(25000000, 50000000),
            'haji' => fake()->numberBetween(60000000, 100000000),
            'wisata_religi' => fake()->numberBetween(15000000, 30000000),
            default => fake()->numberBetween(25000000, 50000000),
        };

        $departureDate = fake()->dateTimeBetween('now', '+6 months');
        $capacity = fake()->randomElement([20, 30, 45, 60]);
        
        return [
            'name' => fake()->randomElement([
                'Umroh Ekonomi',
                'Umroh Premium',
                'Haji Plus',
                'Haji Furoda',
                'Wisata Religi Istanbul',
                'Umroh Ramadhan'
            ]) . ' ' . $duration . ' Hari',
            'type' => $type,
            'price' => $basePrice,
            'duration' => $duration,
            'airline_id' => 1, // Will be set by seeder
            'departure_date' => $departureDate,
            'return_date' => (clone $departureDate)->modify("+{$duration} days"),
            'capacity' => $capacity,
            'available_slots' => fake()->numberBetween($capacity * 0.3, $capacity),
            'description' => fake()->sentence(),
        ];
    }

    /**
     * Indicate that the package is fully booked.
     */
    public function fullyBooked(): static
    {
        return $this->state(fn (array $attributes) => [
            'available_slots' => 0,
        ]);
    }
}