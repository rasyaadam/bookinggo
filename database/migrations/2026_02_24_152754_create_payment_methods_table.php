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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            // Nama metode pembayaran, contoh: "Transfer Bank BCA", "GoPay".
            $table->string('name');
            // Kode unik untuk metode pembayaran, contoh: "BCA_TRANSFER", "GOPAY_QRIS".
            $table->string('code')->unique();
            // Nama pemilik rekening (opsional).
            $table->string('account_name')->nullable();
            // Nomor rekening atau nomor virtual account (opsional).
            $table->string('account_number')->nullable();
            // Path ke file logo (opsional).
            $table->string('logo')->nullable();
            // Instruksi pembayaran untuk ditampilkan kepada pengguna (opsional).
            $table->text('instructions')->nullable();
            // Status untuk mengaktifkan atau menonaktifkan metode pembayaran.
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
