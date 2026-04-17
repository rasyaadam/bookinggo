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
            // Kolom dp_paid_amount dan midtrans_order_id dilewati karena sudah ada.
            // Tidak ada lagi yang perlu ditambahkan ke tabel bookings dalam migrasi ini.
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            // Menambahkan kolom untuk membedakan pembayaran DP atau Pelunasan
            if (!Schema::hasColumn('pembayaran', 'payment_type')) {
                $table->string('payment_type')->nullable()->after('status_pembayaran'); // e.g., 'DP', 'FULL'
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Tidak ada kolom yang perlu di-drop dari tabel bookings oleh migrasi ini.
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn('payment_type');
        });
    }
};
