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
            $table->string('refund_status')->nullable()->after('status'); // Status: pending, success, failed
            $table->decimal('refund_amount', 15, 2)->default(0)->after('refund_status'); // Jumlah dana yang dikembalikan
            $table->timestamp('refund_at')->nullable()->after('refund_amount'); // Waktu pengembalian dana berhasil
            $table->text('refund_reason')->nullable()->after('refund_at'); // Alasan pembatalan dan refund
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['refund_status', 'refund_amount', 'refund_at', 'refund_reason']);
        });
    }
};
