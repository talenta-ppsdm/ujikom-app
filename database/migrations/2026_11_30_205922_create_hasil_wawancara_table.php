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
        Schema::create('hasil_wawancara', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_wawancara_id')->nullable()->constrained('jadwal_wawancara')->onDelete('cascade');
            $table->string('kesimpulan', 255);
            $table->string('keterangan', 255);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_wawancara');
    }
};
