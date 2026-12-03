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
        Schema::table('hasil_wawancara', function (Blueprint $table) {
            $table->text('saran_pengembangan')->nullable()->after('kesimpulan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hasil_wawancara', function (Blueprint $table) {
            $table->dropColumn('saran_pengembangan');
        });
    }
};
