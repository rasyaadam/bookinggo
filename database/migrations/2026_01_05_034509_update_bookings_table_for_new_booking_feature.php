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
            // Drop existing foreign key and column if they exist
            if (Schema::hasColumn('bookings', 'jadwal_id')) {
                $table->dropConstrainedForeignId('jadwal_id'); // Drops FK and column
            }
            // Add new jadwal_id referencing jadwals
            $table->foreignId('jadwal_id')->nullable()->after('lapangan_id')->constrained('jadwals')->onDelete('set null');

            // Drop start_time and end_time
            $table->dropColumn(['start_time', 'end_time']);

            // Add new date and time columns
            $table->date('tanggal_booking')->after('jadwal_id');
            $table->time('jam_mulai')->after('tanggal_booking');
            $table->time('jam_selesai')->after('jam_mulai');

            // Rename 'harga' to 'total_harga' and change type to integer
            $table->integer('harga')->change(); // Change to integer first
            $table->renameColumn('harga', 'total_harga');

            // Rename 'status' to 'status_booking' and change type to enum
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending')->change();
            // We no longer rename the column, it remains 'status'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Reverse jadwal_id changes
            if (Schema::hasColumn('bookings', 'jadwal_id')) {
                $table->dropConstrainedForeignId('jadwal_id');
            }

            // Revert date and time columns
            $table->dropColumn(['tanggal_booking', 'jam_mulai', 'jam_selesai']);
            $table->dateTime('start_time'); // Re-add old columns
            $table->dateTime('end_time');

            // Revert total_harga changes
            $table->renameColumn('total_harga', 'harga');
            $table->decimal('harga', 10, 2)->change(); // Revert to decimal

            // Revert status changes (back to original string status)
            $table->string('status')->default('pending')->change();
        });
    }
};
