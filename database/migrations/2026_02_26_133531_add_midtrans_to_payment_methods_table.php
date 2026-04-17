<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambahkan metode pembayaran Midtrans jika belum ada
        DB::table('payment_methods')->updateOrInsert(
            ['code' => 'MIDTRANS_SNAP'],
            [
                'name' => 'Midtrans (Pembayaran Online)',
                'account_name' => 'Midtrans',
                'account_number' => 'Online',
                'instructions' => 'Pembayaran otomatis melalui Midtrans Snap. Anda bisa membayar menggunakan kartu kredit, transfer bank (VA), e-wallet, dll.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('payment_methods')->where('code', 'MIDTRANS_SNAP')->delete();
    }
};
