<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin users
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@albarokahtravel.com',
        ]);

        User::factory()->create([
            'name' => 'Owner User',
            'email' => 'owner@albarokahtravel.com',
        ]);

        // Seed travel agency data
        $this->call(TravelAgencySeeder::class);
    }
}
