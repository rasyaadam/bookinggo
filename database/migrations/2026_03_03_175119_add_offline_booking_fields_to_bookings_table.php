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
            $table->string('customer_name_offline')->nullable()->after('user_id');
            $table->string('customer_phone_offline')->nullable()->after('customer_name_offline');
            $table->enum('booking_type', ['online', 'offline'])->default('online')->after('status');
            $table->foreignId('user_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['customer_name_offline', 'customer_phone_offline', 'booking_type']);
        });
    }
};
