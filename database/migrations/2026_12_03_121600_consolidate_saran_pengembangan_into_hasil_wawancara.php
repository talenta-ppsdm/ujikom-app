<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('saran_pengembangan')) {
            return;
        }

        $suggestionsQuery = DB::table('saran_pengembangan')->orderBy('id');
        if (Schema::hasColumn('saran_pengembangan', 'deleted_at')) {
            $suggestionsQuery->whereNull('deleted_at');
        }

        $suggestionsQuery->get(['hasil_wawancara_id', 'saran'])
            ->filter(fn ($suggestion) => $suggestion->hasil_wawancara_id !== null)
            ->groupBy('hasil_wawancara_id')
            ->each(function ($suggestions, $hasilWawancaraId) {
                $currentSuggestion = DB::table('hasil_wawancara')
                    ->where('id', $hasilWawancaraId)
                    ->value('saran_pengembangan');
                $suggestionLines = collect([$currentSuggestion])
                    ->merge($suggestions->pluck('saran'))
                    ->filter(fn ($saran) => is_string($saran) && trim($saran) !== '')
                    ->map(fn ($saran) => trim($saran))
                    ->values();

                if ($suggestionLines->isNotEmpty()) {
                    DB::table('hasil_wawancara')
                        ->where('id', $hasilWawancaraId)
                        ->update(['saran_pengembangan' => $suggestionLines->implode(PHP_EOL)]);
                }
            });

        Schema::dropIfExists('saran_pengembangan');
    }

    public function down(): void
    {
        if (Schema::hasTable('saran_pengembangan')) {
            return;
        }

        Schema::create('saran_pengembangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hasil_wawancara_id')
                ->nullable()
                ->constrained('hasil_wawancara')
                ->onDelete('cascade');
            $table->text('saran');
            $table->timestamps();
            $table->softDeletes();
        });

        DB::table('hasil_wawancara')
            ->whereNotNull('saran_pengembangan')
            ->where('saran_pengembangan', '<>', '')
            ->get(['id', 'saran_pengembangan', 'created_at', 'updated_at'])
            ->each(function ($hasilWawancara) {
                DB::table('saran_pengembangan')->insert([
                    'hasil_wawancara_id' => $hasilWawancara->id,
                    'saran' => $hasilWawancara->saran_pengembangan,
                    'created_at' => $hasilWawancara->created_at,
                    'updated_at' => $hasilWawancara->updated_at,
                ]);
            });
    }
};
