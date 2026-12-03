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
        Schema::create('saran_pengembangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hasil_wawancara_id')->nullable()->constrained('hasil_wawancara')->onDelete('cascade');
            $table->text('saran');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saran_pengembangan');
    }
};
