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
        Schema::table('lapangans', function (Blueprint $table) {
            $table->string('regency')->nullable()->after('type');
            $table->string('district')->nullable()->after('regency');
            $table->text('google_maps_url')->nullable()->after('longitude');
        });

        // Migrate current 'alamat' data to 'regency' (since it only stores the regency right now)
        \Illuminate\Support\Facades\DB::table('lapangans')->update([
            'regency' => \Illuminate\Support\Facades\DB::raw('alamat'),
            'alamat' => null
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lapangans', function (Blueprint $table) {
            $table->dropColumn(['regency', 'district', 'google_maps_url']);
        });
    }
};
