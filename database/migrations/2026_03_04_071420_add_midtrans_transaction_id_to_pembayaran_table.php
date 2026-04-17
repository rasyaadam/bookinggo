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
            // Cek apakah kolom-kolom baru sudah ada sebelum mencoba menambahkannya
            // Ini agar migrasi bisa dijalankan ulang tanpa error jika terjadi kegagalan sebagian
            
            if (!Schema::hasColumn('pembayaran', 'payment_type')) {
                $table->enum('payment_type', ['DP', 'FULL'])->default('FULL')->after('status_pembayaran');
            }
            if (!Schema::hasColumn('pembayaran', 'payment_method_id')) {
                $table->unsignedBigInteger('payment_method_id')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('pembayaran', 'midtrans_transaction_id')) {
                $table->string('midtrans_transaction_id')->nullable()->after('status_pembayaran');
            }
            if (!Schema::hasColumn('pembayaran', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('midtrans_transaction_id');
            }
            if (!Schema::hasColumn('pembayaran', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable()->after('verified_at');
            }

            // Hapus index unique dari booking_id jika ada (agar bisa mencatat DP + LUNAS)
            // Di Laravel 11+, kita bisa pakai try-catch atau DB::select untuk cek index, 
            // tapi cara termudah adalah memastikan kolom tersebut tidak unik.
        });
        
        // Coba hapus unique constraint secara manual lewat SQL murni agar lebih aman dari error Laravel
        try {
            DB::statement("ALTER TABLE pembayaran DROP INDEX pembayaran_booking_id_unique");
        } catch (\Exception $e) {
            // Abaikan jika index tidak ditemukan
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn([
                'payment_type',
                'payment_method_id',
                'midtrans_transaction_id',
                'verified_at',
                'verified_by',
            ]);
            
            $table->unique('booking_id');
        });
    }
};
