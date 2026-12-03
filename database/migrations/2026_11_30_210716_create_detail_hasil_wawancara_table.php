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
        Schema::create('detail_hasil_wawancara', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hasil_wawancara_id')->nullable()->constrained('hasil_wawancara')->onDelete('cascade');
            $table->foreignId('kompetensi_teknis_id')->nullable()->constrained('kompetensi_teknis')->onDelete('cascade');
            $table->text('uraian_evidence');
            $table->string('syarat', 255);
            $table->string('hasil_asessment', 255);
            $table->string('gap', 255);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_hasil_wawancara');
    }
};
