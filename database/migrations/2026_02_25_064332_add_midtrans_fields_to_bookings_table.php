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
            $table->string('midtrans_order_id')->nullable()->after('id'); // Tambahkan kolom midtrans_order_id setelah id
            $table->string('payment_status')->nullable()->after('midtrans_order_id'); // Tambahkan kolom payment_status setelah midtrans_order_id
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['midtrans_order_id', 'payment_status']); // Hapus kolom midtrans_order_id dan payment_status
        });
    }
};
