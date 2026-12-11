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
        Schema::table('jadwal_wawancara', function (Blueprint $table) {
            $table->time('jam_mulai_aktual')->nullable()->after('jam_mulai');
            $table->time('jam_selesai_aktual')->nullable()->after('jam_selesai');
            $table->string('kehadiran_penguji', 50)->nullable();
            $table->string('kehadiran_peserta', 50)->nullable();
            $table->json('dokumentasi')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_wawancara', function (Blueprint $table) {
            $table->dropColumn([
                'jam_mulai_aktual', 
                'jam_selesai_aktual', 
                'kehadiran_penguji', 
                'kehadiran_peserta',
                'dokumentasi'
            ]);
        });
    }
};
