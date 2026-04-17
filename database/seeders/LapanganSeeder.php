<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LapanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel lapangans terlebih dahulu
        DB::table('lapangans')->delete();

        $lapangans = [
            // Futsal
            [
                'name' => 'Futsal Lapangan 1', 'type' => 'Futsal', 'price_per_hour' => 150000,
                'description' => 'Lapangan futsal indoor dengan bahan vinyl standar internasional.',
                'image' => 'https://images.unsplash.com/photo-1551955135-9bde6a71c456?q=80&w=1974&auto=format&fit=crop',
            ],
            [
                'name' => 'Futsal Lapangan 2', 'type' => 'Futsal', 'price_per_hour' => 150000,
                'description' => 'Lapangan futsal indoor dengan bahan vinyl standar internasional.',
                'image' => 'https://images.unsplash.com/photo-1551955135-9bde6a71c456?q=80&w=1974&auto=format&fit=crop',
            ],
            [
                'name' => 'Futsal Lapangan 3', 'type' => 'Futsal', 'price_per_hour' => 175000,
                'description' => 'Lapangan futsal indoor premium dengan rumput sintetis kualitas terbaik.',
                'image' => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?q=80&w=1907&auto=format&fit=crop',
            ],
            [
                'name' => 'Futsal Lapangan 4', 'type' => 'Futsal', 'price_per_hour' => 175000,
                'description' => 'Lapangan futsal indoor premium dengan rumput sintetis kualitas terbaik.',
                'image' => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?q=80&w=1907&auto=format&fit=crop',
            ],

            // Badminton
            [
                'name' => 'Badminton Lapangan 1', 'type' => 'Badminton', 'price_per_hour' => 75000,
                'description' => 'Lapangan badminton indoor dengan karpet vinyl standar kompetisi.',
                'image' => 'https://images.unsplash.com/photo-1596299289198-9a7590d75b03?q=80&w=2070&auto=format&fit=crop',
            ],
            [
                'name' => 'Badminton Lapangan 2', 'type' => 'Badminton', 'price_per_hour' => 75000,
                'description' => 'Lapangan badminton indoor dengan karpet vinyl standar kompetisi.',
                'image' => 'https://images.unsplash.com/photo-1596299289198-9a7590d75b03?q=80&w=2070&auto=format&fit=crop',
            ],
            [
                'name' => 'Badminton Lapangan 3', 'type' => 'Badminton', 'price_per_hour' => 75000,
                'description' => 'Lapangan badminton indoor dengan karpet vinyl standar kompetisi.',
                'image' => 'https://images.unsplash.com/photo-1596299289198-9a7590d75b03?q=80&w=2070&auto=format&fit=crop',
            ],
            [
                'name' => 'Badminton Lapangan 4', 'type' => 'Badminton', 'price_per_hour' => 75000,
                'description' => 'Lapangan badminton indoor dengan karpet vinyl standar kompetisi.',
                'image' => 'https://images.unsplash.com/photo-1596299289198-9a7590d75b03?q=80&w=2070&auto=format&fit=crop',
            ],

            // Basket
            [
                'name' => 'Basket Lapangan 1', 'type' => 'Basket', 'price_per_hour' => 250000,
                'description' => 'Lapangan basket full-court indoor dengan lantai kayu premium.',
                'image' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?q=80&w=2070&auto=format&fit=crop',
            ],
            [
                'name' => 'Basket Lapangan 2', 'type' => 'Basket', 'price_per_hour' => 250000,
                'description' => 'Lapangan basket full-court indoor dengan lantai kayu premium.',
                'image' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?q=80&w=2070&auto=format&fit=crop',
            ],

            // Mini Soccer
            [
                'name' => 'Minisoc Lapangan 1', 'type' => 'Mini Soccer', 'price_per_hour' => 450000,
                'description' => 'Lapangan Mini Soccer outdoor dengan rumput sintetis standar FIFA.',
                'image' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?q=80&w=2070&auto=format&fit=crop',
            ],
            [
                'name' => 'Minisoc Lapangan 2', 'type' => 'Mini Soccer', 'price_per_hour' => 450000,
                'description' => 'Lapangan Mini Soccer outdoor dengan rumput sintetis standar FIFA.',
                'image' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?q=80&w=2070&auto=format&fit=crop',
            ],

            // Voli
            [
                'name' => 'Voli Lapangan 1', 'type' => 'Voli', 'price_per_hour' => 125000,
                'description' => 'Lapangan voli indoor dengan lantai vinyl yang nyaman dan aman.',
                'image' => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?q=80&w=1907&auto=format&fit=crop',
            ],
            [
                'name' => 'Voli Lapangan 2', 'type' => 'Voli', 'price_per_hour' => 125000,
                'description' => 'Lapangan voli indoor dengan lantai vinyl yang nyaman dan aman.',
                'image' => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?q=80&w=1907&auto=format&fit=crop',
            ],
            [
                'name' => 'Voli Lapangan 3', 'type' => 'Voli', 'price_per_hour' => 125000,
                'description' => 'Lapangan voli indoor dengan lantai vinyl yang nyaman dan aman.',
                'image' => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?q=80&w=1907&auto=format&fit=crop',
            ],
            [
                'name' => 'Voli Lapangan 4', 'type' => 'Voli', 'price_per_hour' => 125000,
                'description' => 'Lapangan voli indoor dengan lantai vinyl yang nyaman dan aman.',
                'image' => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?q=80&w=1907&auto=format&fit=crop',
            ],

            // Tenis Lapangan
            [
                'name' => 'Tenis Lapangan 1', 'type' => 'Tenis Lapangan', 'price_per_hour' => 200000,
                'description' => 'Lapangan tenis outdoor dengan permukaan hard court standar internasional.',
                'image' => 'images/tenis.png',
            ],
            [
                'name' => 'Tenis Lapangan 2', 'type' => 'Tenis Lapangan', 'price_per_hour' => 200000,
                'description' => 'Lapangan tenis outdoor dengan permukaan hard court standar internasional.',
                'image' => 'images/tenis.png',
            ],

            // Tenis Meja
            [
                'name' => 'Tenis Meja 1', 'type' => 'Tenis Meja', 'price_per_hour' => 50000,
                'description' => 'Meja tenis meja indoor standar ITTF.',
                'image' => 'images/tenis meja.png',
            ],
            [
                'name' => 'Tenis Meja 2', 'type' => 'Tenis Meja', 'price_per_hour' => 50000,
                'description' => 'Meja tenis meja indoor standar ITTF.',
                'image' => 'images/tenis meja.png',
            ],
        ];

        foreach ($lapangans as $lapangan) {
            Lapangan::create($lapangan);
        }
    }
}
