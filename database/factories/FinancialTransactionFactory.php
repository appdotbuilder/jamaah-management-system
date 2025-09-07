<?php

namespace Database\Factories;

use App\Models\ChartOfAccount;
use App\Models\Jamaah;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FinancialTransaction>
 */
class FinancialTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isDebit = fake()->boolean();
        $amount = fake()->numberBetween(100000, 50000000);
        
        return [
            'transaction_date' => fake()->dateTimeBetween('-3 months', 'now'),
            'description' => fake()->randomElement([
                'Pembayaran DP Jamaah',
                'Pelunasan Paket Umroh',
                'Biaya Hotel Makkah',
                'Biaya Transport',
                'Biaya Visa',
                'Refund Pembayaran',
            ]),
            'reference_number' => 'TXN-' . fake()->unique()->numerify('########'),
            'account_id' => 1, // Will be set by seeder
            'debit' => $isDebit ? $amount : 0,
            'credit' => $isDebit ? 0 : $amount,
            'jamaah_id' => fake()->optional(0.7)->numberBetween(1, 3),
            'transaction_type' => fake()->randomElement(['payment', 'expense', 'refund', 'adjustment']),
            'created_by' => 1, // Will be set by seeder
        ];
    }
}