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
            // Hapus foreign key lama
            $table->dropForeign(['jadwal_id']);
            
            // Buat foreign key baru yang mengarah referensinya ke tabel jadwals
            $table->foreign('jadwal_id')
                  ->references('id')->on('jadwals')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Hapus yang baru jika di rollback
            $table->dropForeign(['jadwal_id']);
            
            // Kembalikan ke setting lama
            $table->foreign('jadwal_id')
                  ->references('id')->on('jadwal_lapangan')
                  ->onDelete('set null');
        });
    }
};
