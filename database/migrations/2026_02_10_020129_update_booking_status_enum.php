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
        // Add new enum values to the 'status' column
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending_payment', 'payment_submitted', 'payment_verified', 'payment_rejected', 'full_payment_submitted', 'full_payment_rejected', 'paid', 'cancelled', 'completed', 'dp_paid', 'no_show', 'refunded') DEFAULT 'pending_payment'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert 'status' column to its previous enum values.
        // Note: If data exists with 'dp_paid', 'no_show', or 'refunded',
        // this operation might fail or truncate data if not handled carefully.
        // For production, consider mapping or handling existing data.
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending_payment', 'payment_submitted', 'payment_verified', 'payment_rejected', 'full_payment_submitted', 'full_payment_rejected', 'paid', 'cancelled', 'completed') DEFAULT 'pending_payment'");
    }
};