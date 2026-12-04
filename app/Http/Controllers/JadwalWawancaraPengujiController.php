<?php

namespace App\Http\Controllers;

use App\Enums\JenjangJabatanEnum;
use App\Enums\StatusJadwalWawancaraEnum;
use App\Enums\StatusPemberkasanEnum;
use App\Http\Controllers\Controller;
use App\Models\JadwalWawancara;
use App\Repositories\DetailHasilWawancaraRepository;
use App\Repositories\HasilWawancaraRepository;
use App\Repositories\JadwalWawancaraRepository;
use App\Repositories\PemberkasanRepository;
use App\Repositories\KompetensiTeknisRepository;
use App\Repositories\UraianKompetensiTeknisRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JadwalWawancaraPengujiController extends Controller
{
    protected JadwalWawancaraRepository $jadwalWawancaraRepository;
    protected HasilWawancaraRepository $hasilWawancaraRepository;
    protected DetailHasilWawancaraRepository $detailHasilWawancaraRepository;
    protected PemberkasanRepository $pemberkasanRepository;
    protected KompetensiTeknisRepository $kompetensiTeknisRepository;
    protected UraianKompetensiTeknisRepository $uraianKompetensiTeknisRepository;

    public function __construct(
        JadwalWawancaraRepository $jadwalWawancaraRepository,
        HasilWawancaraRepository $hasilWawancaraRepository,
        DetailHasilWawancaraRepository $detailHasilWawancaraRepository,
        PemberkasanRepository $pemberkasanRepository,
        KompetensiTeknisRepository $kompetensiTeknisRepository,
        UraianKompetensiTeknisRepository $uraianKompetensiTeknisRepository
    )
    {
        $this->jadwalWawancaraRepository = $jadwalWawancaraRepository;
        $this->hasilWawancaraRepository = $hasilWawancaraRepository;
        $this->detailHasilWawancaraRepository = $detailHasilWawancaraRepository;
        $this->pemberkasanRepository = $pemberkasanRepository;
        $this->kompetensiTeknisRepository = $kompetensiTeknisRepository;
        $this->uraianKompetensiTeknisRepository = $uraianKompetensiTeknisRepository;
    }

    public function index()
    {
        $user = Auth::user();
        $jadwalWawancara = $this->jadwalWawancaraRepository->getByPenguji($user->penguji->id)->get();

        return view('penguji.jadwalWawancara', compact('jadwalWawancara'));
    }

    public function edit(string $encryptedWawancaraId)
    {
        // Decrypt the interview schedule identifier and retrieve its related data.
        $jadwalWawancaraId = Crypt::decrypt($encryptedWawancaraId);
        $jadwalWawancara = $this->jadwalWawancaraRepository->find($jadwalWawancaraId);
        
        // Load participant, schedule, and portfolio information required by the assessment page.
        $peserta = $jadwalWawancara->peserta;
        $jadwalUjian = $jadwalWawancara->jadwalUjian;
        $pemberkasan = $this->pemberkasanRepository->getByPesertaAndScheduleWithStatus($peserta->id, $jadwalUjian->id, StatusPemberkasanEnum::SUBMIT_PORTOFOLIO->value);
        
        // Group technical competencies and their level descriptions for the assessment form.
        $kompetensiTeknis = $this->kompetensiTeknisRepository->all();
        $uraianKompetensi = $this->uraianKompetensiTeknisRepository->all();
        $aspekKompetensi = $kompetensiTeknis->map(function ($kompetensi) use ($uraianKompetensi) {
            return [
                'id' => $kompetensi->id,
                'nama' => $kompetensi->nama,
                'uraian' => $kompetensi->deskripsi,
                'levels' => $uraianKompetensi
                    ->where('kompetensi_teknis_id', $kompetensi->id)
                    ->sortBy(fn ($uraian) => (int) $uraian->level)
                    ->values()
                    ->map(fn ($uraian) => [
                        'level' => $uraian->level,
                        'uraian' => $uraian->uraian,
                    ]),
            ];
        })->values();

        // Load previously saved assessments so the form can display existing values.
        $hasilWawancara = $this->hasilWawancaraRepository
            ->getByJadwalWithDetails($jadwalWawancara->id);
        $savedAssessments = $hasilWawancara
            ? $hasilWawancara->details->keyBy('kompetensi_teknis_id')->map(function ($detail) {
                return [
                    'level' => (int) $detail->hasil_asessment,
                    'evidence' => $detail->uraian_evidence,
                ];
            })
            : collect();
        $savedAssessmentsCount = $savedAssessments->keys()
            ->intersect($aspekKompetensi->pluck('id'))
            ->count();

        // Determine whether every required competency aspect has been assessed.
        $allAssessmentsSaved = $aspekKompetensi->isNotEmpty()
            && $savedAssessmentsCount === $aspekKompetensi->count();

        // Determine the target rank level and passing status for the participant.
        $targetJenjang = JenjangJabatanEnum::tryFrom(
            strtolower(trim((string) $pemberkasan->tujuan_jenjang))
        );
        $targetLevel = $targetJenjang?->level();
        $targetJenjangLabel = $targetJenjang?->label()
            ?? (filled($pemberkasan->tujuan_jenjang) ? ucwords($pemberkasan->tujuan_jenjang) : 'Tidak diketahui');
        $assessmentLevels = $savedAssessments->pluck('level')->all();
        $qualifiedAspectCount = $targetJenjang?->qualifiedAspectCount($assessmentLevels) ?? 0;
        $kesimpulan = $allAssessmentsSaved && $targetJenjang
            ? ($targetJenjang->meetsPassingThreshold($assessmentLevels) ? 'Lulus' : 'Tidak Lulus')
            : null;

        // Prepare remaining view variables for assessment navigation and saved notes.
        $aspekTerpilih = 0;
        $levelTerpilih = null;
        $keterangan = $hasilWawancara?->keterangan;
        if (
            $keterangan === 'Penilaian wawancara sedang berlangsung.'
            || preg_match('/^\d+ dari \d+ aspek mencapai minimal level \d+ untuk .+\.$/u', (string) $keterangan)
        ) {
            $keterangan = '';
        }
        $saranPengembangan = $hasilWawancara?->saran_pengembangan;

        return view('penguji.detailJadwalWawancara', compact([
            'jadwalWawancara',
            'peserta', 
            'pemberkasan', 
            'jadwalUjian', 
            'aspekKompetensi',
            'aspekTerpilih',
            'levelTerpilih',
            'savedAssessments',
            'savedAssessmentsCount',
            'allAssessmentsSaved',
            'kesimpulan',
            'targetLevel',
            'targetJenjangLabel',
            'qualifiedAspectCount',
            'keterangan',
            'saranPengembangan',
        ]));
    }

    public function saveAssessment(Request $request, string $encryptedWawancaraId)
    {
        // Decrypt the schedule identifier and verify that the authenticated examiner owns it.
        $jadwalWawancaraId = Crypt::decrypt($encryptedWawancaraId);
        $jadwalWawancara = $this->jadwalWawancaraRepository->find($jadwalWawancaraId);
        $penguji = Auth::user()->penguji;

        abort_unless($penguji && (int) $jadwalWawancara->penguji_id === (int) $penguji->id, 403);

        // Validate the competency aspect, selected level, and evidence submitted by the examiner.
        $validated = $request->validate([
            'kompetensi_teknis_id' => ['required', 'integer', 'exists:kompetensi_teknis,id'],
            'level' => [
                'required',
                'integer',
                Rule::exists('uraian_kompetensi_teknis', 'level')
                    ->where(fn ($query) => $query->where('kompetensi_teknis_id', $request->input('kompetensi_teknis_id'))),
            ],
            'uraian_evidence' => ['required', 'string', 'max:10000'],
        ]);

        // Resolve the participant's target rank because it determines the required level.
        $pemberkasan = $this->pemberkasanRepository->getByPesertaAndScheduleWithStatus(
            $jadwalWawancara->peserta_id,
            $jadwalWawancara->jadwal_ujian_id,
            StatusPemberkasanEnum::SUBMIT_PORTOFOLIO->value
        );
        $targetJenjang = JenjangJabatanEnum::tryFrom(
            strtolower(trim((string) $pemberkasan?->tujuan_jenjang))
        );

        if (!$pemberkasan || !$targetJenjang) {
            return response()->json([
                'message' => 'Jenjang tujuan peserta tidak dikenali. Periksa data pemberkasan terlebih dahulu.',
            ], 422);
        }

        // Prepare the required aspect list and target rank level for the saving process.
        $requiredAspectIds = $this->kompetensiTeknisRepository->all()->pluck('id');
        $levelSyarat = $targetJenjang->level();

        // Save the assessment atomically and recalculate the interview conclusion.
        $assessmentResult = DB::transaction(function () use ($jadwalWawancara, $validated, $requiredAspectIds, $targetJenjang, $levelSyarat) {
            $gap = $levelSyarat - $validated['level'];

            // Create the interview result record if it does not exist yet.
            $hasilWawancara = $this->hasilWawancaraRepository
                ->firstOrCreateDraft($jadwalWawancara->id);

            // Insert or update the examiner's assessment for the selected competency aspect.
            $this->detailHasilWawancaraRepository->updateOrCreateAssessment(
                [
                    'hasil_wawancara_id' => $hasilWawancara->id,
                    'kompetensi_teknis_id' => $validated['kompetensi_teknis_id'],
                ],
                [
                    'uraian_evidence' => $validated['uraian_evidence'],
                    'syarat' => (string) $levelSyarat,
                    'hasil_asessment' => (string) $validated['level'],
                    'gap' => (string) $gap,
                ]
            );

            // Reload saved details to check completion and calculate the qualified aspect count.
            $assessmentDetails = $hasilWawancara->details()
                ->whereIn('kompetensi_teknis_id', $requiredAspectIds)
                ->get();
            $allAssessmentsSaved = $requiredAspectIds->isNotEmpty()
                && $requiredAspectIds->diff($assessmentDetails->pluck('kompetensi_teknis_id'))->isEmpty();
            $assessmentLevels = $assessmentDetails->pluck('hasil_asessment')->all();
            $qualifiedAspectCount = $targetJenjang->qualifiedAspectCount($assessmentLevels);

            // Set an automatic conclusion only after every competency aspect has been assessed.
            if ($allAssessmentsSaved) {
                $kesimpulan = $targetJenjang->meetsPassingThreshold($assessmentLevels)
                    ? 'Lulus'
                    : 'Tidak Lulus';
            } else {
                $kesimpulan = 'Dalam Proses';
            }

            // Persist the conclusion and clear the legacy processing text.
            $hasilWawancara->update([
                'kesimpulan' => $kesimpulan,
                'keterangan' => '',
            ]);

            // Complete the schedule after the examiner saves an assessment.
            $this->markScheduleAsCompleted($jadwalWawancara->id);

            return [
                'all_saved' => $allAssessmentsSaved,
                'saved_count' => $assessmentDetails->pluck('kompetensi_teknis_id')->unique()->count(),
                'total_aspects' => $requiredAspectIds->count(),
                'qualified_aspect_count' => $qualifiedAspectCount,
                'target_level' => $levelSyarat,
                'target_jenjang' => $targetJenjang->label(),
                'conclusion' => $allAssessmentsSaved ? $kesimpulan : null,
            ];
        });

        // Return the newly calculated assessment state for immediate display on the page.
        return response()->json([
            'message' => 'Penilaian aspek berhasil disimpan.',
            'assessment' => $assessmentResult,
        ]);
    }

    public function saveResultDetails(Request $request, string $encryptedWawancaraId)
    {
        // Decrypt the schedule identifier and verify that the authenticated examiner owns it.
        $jadwalWawancaraId = Crypt::decrypt($encryptedWawancaraId);
        $jadwalWawancara = $this->jadwalWawancaraRepository->find($jadwalWawancaraId);
        $penguji = Auth::user()->penguji;

        abort_unless($penguji && (int) $jadwalWawancara->penguji_id === (int) $penguji->id, 403);

        // Validate the required explanation and optional development suggestion.
        $validated = $request->validate([
            'keterangan' => ['required', 'string', 'max:255'],
            'saran_pengembangan' => ['nullable', 'string', 'max:10000'],
        ]);

        // Verify that every required competency aspect has been assessed before saving details.
        $requiredAspectIds = $this->kompetensiTeknisRepository->all()->pluck('id');
        $hasilWawancaraTersimpan = $this->hasilWawancaraRepository
            ->getByJadwalWithDetails($jadwalWawancara->id);
        $savedAspectIds = $hasilWawancaraTersimpan
            ? $hasilWawancaraTersimpan->details->pluck('kompetensi_teknis_id')
            : collect();

        if ($requiredAspectIds->isEmpty() || $requiredAspectIds->diff($savedAspectIds)->isNotEmpty()) {
            return response()->json([
                'message' => 'Simpan penilaian untuk seluruh aspek kompetensi sebelum mengisi keterangan hasil wawancara.',
            ], 422);
        }

        // Save the final explanation and development suggestion in a database transaction.
        DB::transaction(function () use ($jadwalWawancara, $validated) {
            $hasilWawancara = $this->hasilWawancaraRepository
                ->firstOrCreateDraft($jadwalWawancara->id);

            // Store the examiner's explanation and an optional development suggestion.
            $hasilWawancara->update([
                'keterangan' => trim($validated['keterangan']),
                'saran_pengembangan' => filled($validated['saran_pengembangan'] ?? null)
                    ? trim($validated['saran_pengembangan'])
                    : null,
            ]);

            // Complete the schedule after the examiner saves the final interview details.
            $this->markScheduleAsCompleted($jadwalWawancara->id);
        });

        return response()->json(['message' => 'Keterangan hasil wawancara dan saran pengembangan berhasil disimpan.']);
    }

    /**
     * Mark a scheduled interview as completed after the examiner saves an assessment
     * or the final interview result details.
     */
    private function markScheduleAsCompleted(int $jadwalWawancaraId): void
    {
        JadwalWawancara::query()
            ->whereKey($jadwalWawancaraId)
            ->where('status', StatusJadwalWawancaraEnum::TERJADWAL->value)
            ->update(['status' => StatusJadwalWawancaraEnum::SELESAI->value]);
    }

}
