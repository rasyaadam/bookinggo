<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Testimonial::create([
            'name' => 'Budi Santoso',
            'role' => 'Pemilik Lapangan',
            'content' => 'Sejak bergabung dengan lapango, omzet lapangan kami naik pesat karena lebih mudah dipesan secara online tanpa saya harus standby membalas chat.',
            'rating' => 5,
        ]);

        \App\Models\Testimonial::create([
            'name' => 'Siti Aminah',
            'role' => 'Pengelola Fasilitas',
            'content' => 'Website yang sangat stabil, anti lemot saat memuat gambar lapangan, dan manajemen sistem pembayarannya sangat menghemat waktu kami.',
            'rating' => 5,
        ]);

        \App\Models\Testimonial::create([
            'name' => 'Ariq Pratama',
            'role' => 'Pecinta Olahraga',
            'content' => 'Gak ribet lagi nyari lapangan kosong buat main futsal malam minggu. Buka lapango, filter, klik, dan langsung booking. Asli mempermudah banget.',
            'rating' => 4, // From the SVG half star in original blade
        ]);
    }
}
