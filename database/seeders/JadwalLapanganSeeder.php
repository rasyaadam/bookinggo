<?php

namespace Database\Seeders;

use App\Models\JadwalLapangan;
use App\Models\Lapangan;
use Illuminate\Database\Seeder;

class JadwalLapanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all lapangans
        $lapangans = Lapangan::all();

        $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

        foreach ($lapangans as $lapangan) {
            foreach ($days as $day) {
                JadwalLapangan::create([
                    'lapangan_id' => $lapangan->id,
                    'hari' => $day,
                    'jam_buka' => '08:00:00',
                    'jam_tutup' => '22:00:00',
                    'harga_per_jam' => $lapangan->price_per_hour ?? 50000, // Use lapangan price or a default
                    'status' => 'aktif',
                ]);
            }
        }
    }
}
