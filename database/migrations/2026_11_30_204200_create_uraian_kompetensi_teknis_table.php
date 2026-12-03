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
        Schema::create('uraian_kompetensi_teknis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kompetensi_teknis_id')->nullable()->constrained('kompetensi_teknis')->onDelete('cascade');
            $table->string('uraian', 255);
            $table->string('level', 20);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uraian_kompetensi_teknis');
    }
};
