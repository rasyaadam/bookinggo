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
            // Drop the existing 'tanggal' column (which is an enum of days)
            // It's important to check if the column exists before dropping to prevent errors
            if (Schema::hasColumn('jadwals', 'tanggal')) {
                $table->dropColumn('tanggal');
            }

            // Add a new 'tanggal' column of type date
            $table->date('tanggal')->nullable()->after('lapangan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            // Revert changes in the down method
            if (Schema::hasColumn('jadwals', 'tanggal')) {
                $table->dropColumn('tanggal');
            }
            // Add back the 'tanggal' column as an enum type, as it was previously
            // Note: This assumes the previous enum definition was 'senin', 'selasa', etc.
            $table->enum('tanggal', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'])
                  ->nullable()
                  ->after('lapangan_id');
        });
    }
};