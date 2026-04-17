<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory; // Make sure to use the User model

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lapangan>
 */
class LapanganFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['Futsal', 'Badminton', 'Basket'];
        $type = $this->faker->randomElement($types);

        return [
            'owner_id' => User::factory(), // Automatically create an owner if not provided
            'name' => 'Lapangan '.$type.' '.$this->faker->numberBetween(1, 3),
            'type' => $type,
            'description' => $this->faker->paragraph,
            'image' => 'images/lapangan-default.jpg', // Placeholder image
            'price_per_hour' => $this->faker->randomElement([100000, 125000, 150000, 200000]),
            'fasilitas' => $this->faker->sentence, // Assuming default facility
            'alamat' => $this->faker->address, // Assuming default address
            'status' => 'pending', // Default status for new fields
            'rejection_reason' => null,
            'verified_at' => null,
        ];
    }
}
