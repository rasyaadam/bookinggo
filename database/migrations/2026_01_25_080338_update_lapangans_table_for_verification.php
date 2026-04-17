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
        Schema::table('lapangans', function (Blueprint $table) {
            // Drop the old string 'status' column
            $table->dropColumn('status');

            // Rename 'status_verifikasi' to 'status'
            $table->renameColumn('status_verifikasi', 'status');

            // Add 'verified_at' column
            $table->timestamp('verified_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lapangans', function (Blueprint $table) {
            // Revert 'verified_at'
            $table->dropColumn('verified_at');

            // Revert 'status' to 'status_verifikasi'
            $table->renameColumn('status', 'status_verifikasi');

            // Revert the old string 'status' column (this would require re-adding it, but usually not needed for rollback if data loss is acceptable)
            // For a perfect rollback, we would need to know the type/default of the original 'status' column
            // For now, we'll just re-add a placeholder string column
            $table->string('status')->default('aktif')->after('price_per_hour');
        });
    }
};
