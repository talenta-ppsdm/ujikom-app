<?php

namespace Tests\Feature;

use App\Models\HasilWawancara;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HasilWawancaraSuggestionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_interview_result_can_have_multiple_development_suggestions(): void
    {
        $hasilWawancara = HasilWawancara::create([
            'kesimpulan' => 'Lulus',
            'keterangan' => 'Memenuhi kompetensi.',
        ]);

        $hasilWawancara->saranPengembangan()->createMany([
            ['saran' => 'Perdalam analisis kebijakan.'],
            ['saran' => 'Tingkatkan keterampilan komunikasi.'],
        ]);

        $this->assertSame(
            [
                'Perdalam analisis kebijakan.',
                'Tingkatkan keterampilan komunikasi.',
            ],
            $hasilWawancara->fresh()->saranPengembangan->pluck('saran')->all()
        );
    }
}
