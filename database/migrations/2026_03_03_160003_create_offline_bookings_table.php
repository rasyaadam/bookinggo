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
        // Drop table if it exists to avoid "table already exists" error during fresh migration
        Schema::dropIfExists('offline_bookings');
        
        Schema::create('offline_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade'); // Link ke users (asumsi owner adalah user dengan role tertentu)
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->foreignId('lapangan_id')->constrained()->onDelete('cascade'); // Link ke lapangan
            $table->date('tanggal_booking');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->decimal('total_harga', 10, 2); // Harga bisa memiliki desimal
            $table->string('status_pembayaran')->default('pending'); // e.g., pending, dibayar, dibatalkan
            $table->string('payment_method')->nullable(); // e.g., tunai, transfer_manual
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offline_bookings');
    }
};
