<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Nonaktifkan foreign key check sementara agar bisa truncate
        Schema::disableForeignKeyConstraints();
        
        DB::table('jadwals')->truncate();
        
        // Aktifkan kembali
        Schema::enableForeignKeyConstraints();

        // Ubah tipe kolom hari menjadi ENUM
        DB::statement("ALTER TABLE jadwals MODIFY COLUMN hari ENUM('senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            $table->string('hari')->change();
        });
    }
};
