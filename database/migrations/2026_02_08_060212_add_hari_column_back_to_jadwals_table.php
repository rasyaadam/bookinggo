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
            // Drop the 'tanggal' column that was added
            $table->dropColumn('tanggal');

            // Add back the 'hari' column as an enum
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'])
                  ->after('lapangan_id'); // Place it back after lapangan_id
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            // Drop the 'hari' column that was added
            $table->dropColumn('hari');

            // Add back the 'tanggal' column as a date type
            $table->date('tanggal')->nullable()->after('lapangan_id');
        });
    }
};