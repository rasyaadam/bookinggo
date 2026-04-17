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
        Schema::table('pembayaran', function (Blueprint $table) {
            // Hapus kolom enum yang lama.
            $table->dropColumn('metode_pembayaran');

            // Tambahkan kolom foreign key yang baru setelah user_id.
            // Kolom ini akan berelasi dengan tabel payment_methods.
            // constrained() akan otomatis menggunakan 'id' dari tabel 'payment_methods'.
            // nullable() ditambahkan untuk sementara agar tidak error jika ada data lama.
            // onDelete('SET NULL') berarti jika sebuah metode pembayaran dihapus, nilai di sini akan menjadi NULL.
            $table->foreignId('payment_method_id')->after('user_id')->nullable()->constrained('payment_methods')->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            // Hapus foreign key dan kolom payment_method_id.
            $table->dropForeign(['payment_method_id']);
            $table->dropColumn('payment_method_id');

            // Kembalikan kolom enum seperti semula.
            $table->enum('metode_pembayaran', ['transfer'])->default('transfer')->after('user_id');
        });
    }
};
