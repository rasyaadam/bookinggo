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
        // Menambahkan soft deletes ke tabel bookings
        Schema::table('bookings', function (Blueprint $table) {
            $table->softDeletes(); // Menambahkan kolom deleted_at
        });

        // Menambahkan soft deletes ke tabel pembayaran
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->softDeletes(); // Menambahkan kolom deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Menghapus kolom deleted_at jika migrasi di-rollback
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
