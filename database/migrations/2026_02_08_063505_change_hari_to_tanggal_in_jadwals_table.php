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
        Schema::table('jadwals', function (Blueprint $table) {
            // Drop the 'hari' column if it exists
            if (Schema::hasColumn('jadwals', 'hari')) {
                $table->dropColumn('hari');
            }
            // Add the 'tanggal' column as an enum type after 'lapangan_id'
            $table->enum('tanggal', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'])
                  ->nullable()
                  ->after('lapangan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            // Drop the 'tanggal' column if it exists
            if (Schema::hasColumn('jadwals', 'tanggal')) {
                $table->dropColumn('tanggal');
            }
            // Add the 'hari' column back as an enum after 'lapangan_id'
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'])
                  ->nullable()
                  ->after('lapangan_id');
        });
    }
};