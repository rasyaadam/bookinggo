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
        // Create a specific user for testing
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone_number' => '081234567890', // Explicitly add phone number
        ]);

        // Create 10 random users
        User::factory(10)->create();

        // Call the LapanganSeeder
        $this->call(LapanganSeeder::class);

        // Call the SuperAdminSeeder
        $this->call(AdminSeeder::class);

        // Call the JadwalLapanganSeeder
        $this->call(JadwalLapanganSeeder::class);

        // Call the PaymentMethodSeeder
        $this->call(PaymentMethodSeeder::class);
    }
}
