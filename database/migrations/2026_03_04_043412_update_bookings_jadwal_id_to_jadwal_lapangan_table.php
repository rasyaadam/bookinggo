<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Hapus foreign key yang lama yang merujuk ke tabel 'jadwals'
            $table->dropConstrainedForeignId('jadwal_id');

            // Tambahkan foreign key baru yang merujuk ke tabel 'jadwal_lapangan'
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwal_lapangan')->onDelete('set null')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Hapus foreign key yang baru
            $table->dropConstrainedForeignId('jadwal_id');

            // Tambahkan kembali foreign key yang lama yang merujuk ke tabel 'jadwals'
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwals')->onDelete('set null')->change();
        });
    }
};
