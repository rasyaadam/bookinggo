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
            // Kita ubah dari ENUM ke STRING agar lebih fleksibel di masa depan
            $table->string('status', 50)->default('pending_payment')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Jika rollback, kita bisa mengembalikannya ke enum jika memang diperlukan
            // Namun secara profesional, string lebih aman untuk pengembangan cepat
            $table->string('status', 20)->default('pending')->change();
        });
    }
};
