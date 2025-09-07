<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\MarketingPartner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Jamaah>
 */
class JamaahFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalAmount = fake()->numberBetween(25000000, 75000000);
        $paidAmount = fake()->numberBetween(0, $totalAmount);
        $remainingBalance = $totalAmount - $paidAmount;
        $paymentStatus = $remainingBalance <= 0 ? 'lunas' : 'belum_lunas';
        
        return [
            'name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->optional(0.7)->email(),
            'address' => fake()->optional(0.8)->address(),
            'package_id' => 1, // Will be set by seeder
            'payment_status' => $paymentStatus,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'remaining_balance' => $remainingBalance,
            'registration_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'marketing_partner_id' => fake()->optional(0.6)->numberBetween(1, 4),
            'notes' => fake()->optional(0.3)->sentence(),
        ];
    }

    /**
     * Indicate that the jamaah has fully paid.
     */
    public function fullyPaid(): static
    {
        return $this->state(fn (array $attributes) => [
            'paid_amount' => $attributes['total_amount'],
            'remaining_balance' => 0,
            'payment_status' => 'lunas',
        ]);
    }

    /**
     * Indicate that the jamaah has outstanding balance.
     */
    public function outstandingBalance(): static
    {
        return $this->state(fn (array $attributes) => [
            'paid_amount' => $attributes['total_amount'] * 0.5,
            'remaining_balance' => $attributes['total_amount'] * 0.5,
            'payment_status' => 'belum_lunas',
        ]);
    }
}