<?php

namespace Tests\Feature;

use App\Models\HasilWawancara;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HasilWawancaraSuggestionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_interview_result_stores_development_suggestion_in_its_column(): void
    {
        $hasilWawancara = HasilWawancara::create([
            'kesimpulan' => 'Lulus',
            'keterangan' => 'Memenuhi kompetensi.',
            'saran_pengembangan' => 'Perdalam analisis kebijakan.',
        ]);

        $this->assertSame('Perdalam analisis kebijakan.', $hasilWawancara->fresh()->saran_pengembangan);
    }
}
