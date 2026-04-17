<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga_khusus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lapangan_id')->constrained('lapangans')->onDelete('cascade');
            // Hari 'senin'–'minggu', null berarti berlaku untuk semua hari (belum dipakai, untuk masa depan)
            $table->enum('hari', ['senin','selasa','rabu','kamis','jumat','sabtu','minggu'])->nullable();
            // Rentang jam berlakunya harga khusus
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            // Harga yang diterapkan pada rentang jam ini
            $table->unsignedBigInteger('harga');
            // Label opsional misalnya "Prime Time", "Harga Pagi", "Weekend"
            $table->string('label')->nullable();
            // Apakah aturan ini aktif?
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['lapangan_id', 'hari']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_khusus');
    }
};
