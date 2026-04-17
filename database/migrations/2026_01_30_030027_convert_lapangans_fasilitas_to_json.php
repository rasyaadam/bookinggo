<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Add this line

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('lapangans')->get()->each(function ($lapangan) {
            if (is_string($lapangan->fasilitas) && !empty($lapangan->fasilitas)) {
                $facilitiesArray = array_map('trim', explode(',', $lapangan->fasilitas));
                $facilitiesArray = array_filter($facilitiesArray); // Remove empty values

                DB::table('lapangans')->where('id', $lapangan->id)->update([
                    'fasilitas' => json_encode($facilitiesArray),
                ]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('lapangans')->get()->each(function ($lapangan) {
            // Revert to original string format if needed, or simply nullify/empty string
            // For now, we can set it to null or empty string as we don't know original string format.
            DB::table('lapangans')->where('id', $lapangan->id)->update([
                'fasilitas' => null, // Or an empty string ''
            ]);
        });
    }
};
