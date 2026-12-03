<?php

namespace App\Http\Controllers;

use App\Enums\JenjangJabatanEnum;
use App\Enums\StatusPemberkasanEnum;
use App\Http\Controllers\Controller;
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
        $jadwalWawancaraId = Crypt::decrypt($encryptedWawancaraId);
        $jadwalWawancara = $this->jadwalWawancaraRepository->find($jadwalWawancaraId);
        
        $peserta = $jadwalWawancara->peserta;
        $jadwalUjian = $jadwalWawancara->jadwalUjian;
        $pemberkasan = $this->pemberkasanRepository->getByPesertaAndScheduleWithStatus($peserta->id, $jadwalUjian->id, StatusPemberkasanEnum::SUBMIT_PORTOFOLIO->value);
        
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
        $allAssessmentsSaved = $aspekKompetensi->isNotEmpty()
            && $savedAssessmentsCount === $aspekKompetensi->count();
        $aspekTerpilih = 0;
        $levelTerpilih = null;
        $kesimpulan = $hasilWawancara?->kesimpulan;
        $keterangan = $hasilWawancara?->keterangan;
        $saranPengembangan = $hasilWawancara
            ? $hasilWawancara->saranPengembangan->pluck('saran')->all()
            : [];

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
            'keterangan',
            'saranPengembangan',
        ]));
    }

    public function saveAssessment(Request $request, string $encryptedWawancaraId)
    {
        $jadwalWawancaraId = Crypt::decrypt($encryptedWawancaraId);
        $jadwalWawancara = $this->jadwalWawancaraRepository->find($jadwalWawancaraId);
        $penguji = Auth::user()->penguji;

        abort_unless($penguji && (int) $jadwalWawancara->penguji_id === (int) $penguji->id, 403);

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
        
        DB::transaction(function () use ($jadwalWawancara, $validated) {
            // Handling syarat
            $pemberkasan = $this->pemberkasanRepository->getByPesertaAndScheduleWithStatus(
                $jadwalWawancara->peserta_id,
                $jadwalWawancara->jadwal_ujian_id,
                StatusPemberkasanEnum::SUBMIT_PORTOFOLIO->value
            );
            $jenjangTujuan = $pemberkasan->tujuan_jenjang;
            
            // Handling gap
            $levelSyarat = JenjangJabatanEnum::levelFromValue(strtolower($jenjangTujuan));
            $gap = $levelSyarat !== null ? $levelSyarat - $validated['level'] : null;

            $hasilWawancara = $this->hasilWawancaraRepository
                ->firstOrCreateDraft($jadwalWawancara->id);

            $this->detailHasilWawancaraRepository->updateOrCreateAssessment(
                [
                    'hasil_wawancara_id' => $hasilWawancara->id,
                    'kompetensi_teknis_id' => $validated['kompetensi_teknis_id'],
                ],
                [
                    'uraian_evidence' => $validated['uraian_evidence'],
                    'syarat' => $levelSyarat !== null ? (string) $levelSyarat : null,
                    'hasil_asessment' => (string) $validated['level'],
                    'gap' => $gap !== null ? (string) $gap : null,
                ]
            );
        });

        return response()->json(['message' => 'Penilaian aspek berhasil disimpan.']);
    }

    public function saveConclusion(Request $request, string $encryptedWawancaraId)
    {
        $jadwalWawancaraId = Crypt::decrypt($encryptedWawancaraId);
        $jadwalWawancara = $this->jadwalWawancaraRepository->find($jadwalWawancaraId);
        $penguji = Auth::user()->penguji;

        abort_unless($penguji && (int) $jadwalWawancara->penguji_id === (int) $penguji->id, 403);

        $validated = $request->validate([
            'kesimpulan' => ['required', Rule::in(['Lulus', 'Tidak Lulus'])],
            'keterangan' => ['required', 'string', 'max:255'],
            'saran_pengembangan' => ['nullable', 'array'],
            'saran_pengembangan.*' => ['nullable', 'string', 'max:10000'],
        ]);

        $requiredAspectIds = $this->kompetensiTeknisRepository->all()->pluck('id');
        $hasilWawancaraTersimpan = $this->hasilWawancaraRepository
            ->getByJadwalWithDetails($jadwalWawancara->id);
        $savedAspectIds = $hasilWawancaraTersimpan
            ? $hasilWawancaraTersimpan->details->pluck('kompetensi_teknis_id')
            : collect();

        if ($requiredAspectIds->isEmpty() || $requiredAspectIds->diff($savedAspectIds)->isNotEmpty()) {
            return response()->json([
                'message' => 'Simpan penilaian untuk seluruh aspek kompetensi sebelum mengisi kesimpulan.',
            ], 422);
        }

        DB::transaction(function () use ($jadwalWawancara, $validated) {
            $hasilWawancara = $this->hasilWawancaraRepository
                ->firstOrCreateDraft($jadwalWawancara->id);
            $hasilWawancara->update([
                'kesimpulan' => $validated['kesimpulan'],
                'keterangan' => $validated['keterangan'],
            ]);

            $saranMasuk = collect($validated['saran_pengembangan'] ?? [])
                ->filter(fn ($saran) => is_string($saran) && trim($saran) !== '')
                ->map(fn ($saran) => trim($saran))
                ->values();
            $saranTersimpan = $hasilWawancara->saranPengembangan()->get();

            foreach ($saranMasuk as $index => $saran) {
                $saranSebelumnya = $saranTersimpan->get($index);
                if ($saranSebelumnya) {
                    $saranSebelumnya->update(['saran' => $saran]);
                } else {
                    $hasilWawancara->saranPengembangan()->create(['saran' => $saran]);
                }
            }

            $saranTersimpan
                ->slice($saranMasuk->count())
                ->each(fn ($saran) => $saran->delete());
        });

        return response()->json(['message' => 'Kesimpulan wawancara berhasil disimpan.']);
    }

}
