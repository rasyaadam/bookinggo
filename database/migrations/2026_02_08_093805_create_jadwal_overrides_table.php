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
        Schema::create('jadwal_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lapangan_id')->constrained('lapangans')->onDelete('cascade');
            $table->date('date');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->enum('status', ['available', 'unavailable']); // available, unavailable
            $table->string('description')->nullable();
            $table->timestamps();

            $table->index(['lapangan_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_overrides');
    }
};
