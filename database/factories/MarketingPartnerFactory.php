<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MarketingPartner>
 */
class MarketingPartnerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' Travel',
            'type' => fake()->randomElement(['agent', 'online', 'direct', 'referral']),
            'contact_person' => fake()->name(),
            'phone' => fake()->phoneNumber(),
        ];
    }
}