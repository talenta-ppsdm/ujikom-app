<?php

namespace App\Http\Controllers;

use App\Enums\StatusJadwalCbtEnum;
use App\Enums\RoleUserEnum;
use App\Enums\TujuanUjianEnum;
use App\Models\Cbt;
use App\Models\JadwalCbt;
use App\Models\JadwalUjian;
use App\Models\Peserta;
use App\Repositories\CbtRepository;
use App\Repositories\JadwalCbtRepository;
use App\Repositories\JadwalUjianRepository;
use App\Repositories\PengujiRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class JadwalCbtController extends Controller
{
    protected CbtRepository $cbtRepository;
    protected PengujiRepository $pengujiRepository;
    protected JadwalUjianRepository $jadwalUjianRepository;

    public function  __construct(
        CbtRepository $cbtRepository,
        PengujiRepository $pengujiRepository,
        JadwalUjianRepository $jadwalUjianRepository,
    )
    {
        $this->cbtRepository         = $cbtRepository;
        $this->pengujiRepository     = $pengujiRepository;
        $this->jadwalUjianRepository = $jadwalUjianRepository;
    }

    public function index()
    {
        $jadwalCbt      = $this->cbtRepository->all();
        $oldPesertaId   = old('peserta_id');
        $oldPeserta     = is_scalar($oldPesertaId) && $oldPesertaId !== ''
            ? Peserta::query()->select('id', 'nama', 'nip', 'email')->find($oldPesertaId)
            : null;
        $tujuan         = TujuanUjianEnum::options();
        $listStatus     = Cbt::getStatusLabels();

        // Handling jadwal ujian
        $jadwalUjian = $this->jadwalUjianRepository->getActiveSchedule();

        return view('/admin/jadwalCbt', compact(
            'jadwalCbt', 
            'oldPeserta',
            'tujuan',
            'listStatus',
            'jadwalUjian'
        ));
    }

    public function searchPeserta(Request $request)
    {
        abort_unless($request->user()?->role === RoleUserEnum::ADMIN->value, 403);

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $term = trim($validated['q'] ?? '');

        if (Str::length($term) < 2) {
            return response()->json(['data' => []]);
        }

        $searchTerm = '%' . $term . '%';
        $peserta = Peserta::query()
            ->select('id', 'nama', 'nip', 'email')
            ->where(function ($query) use ($searchTerm) {
                $query->where('nama', 'like', $searchTerm)
                    ->orWhere('nip', 'like', $searchTerm)
                    ->orWhere('email', 'like', $searchTerm);
            })
            ->orderBy('nama')
            ->limit(20)
            ->get();

        return response()->json(['data' => $peserta]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'peserta_id'      => 'required|exists:peserta,id',
            'tanggal_ujian'   => 'required|date',
            'waktu_mulai'     => 'required|date_format:H:i',
            'waktu_selesai'   => 'required|date_format:H:i|after:waktu_mulai',
            'keterangan'      => 'nullable|string|max:255',
            'jadwal_ujian_id' => 'required|exists:jadwal_ujian,id',
        ]);

        $hasActiveUjian = $this->cbtRepository->hasActiveUjian($request->peserta_id);
        if ($hasActiveUjian) {
            if ($hasActiveUjian) {
                return redirect()->back()->with('error', 'Gagal: Terdapat ujian yang sedang berlangsung/terjadwal.');
            }
        }

        // count the duration in minutes
        $waktuMulai = \Carbon\Carbon::createFromFormat('H:i', $validatedData['waktu_mulai']);
        $waktuSelesai = \Carbon\Carbon::createFromFormat('H:i', $validatedData['waktu_selesai']);
        $durasi = $waktuMulai->diffInMinutes($waktuSelesai);

        $status = array_key_first(Cbt::getStatusLabels());

        $this->cbtRepository->create(array_merge($validatedData, [
            'durasi' => $durasi, 
            'status' => $status, 
        ]));

        return redirect()->route('admin.jadwal-cbt.index')->with('success', 'Jadwal ujian berhasil ditambahkan');
    }

    public function update(Request $request, string $encryptedId)
    {
        $validatedData = $request->validate([
            'peserta_id'        => 'required|exists:peserta,id',
            'jadwal_ujian_id'   => 'required|exists:jadwal_ujian,id',
            'status'            => 'required',
            'tanggal_ujian'     => 'required|date',
            'waktu_mulai'       => 'required|date_format:H:i',
            'waktu_selesai'     => 'required|date_format:H:i|after:waktu_mulai',
            'keterangan'        => 'nullable|string|max:255',
        ]);

        try {
            $id = Crypt::decrypt($encryptedId);

            // count the duration in minutes
            $waktuMulai = \Carbon\Carbon::createFromFormat('H:i', $validatedData['waktu_mulai']);
            $waktuSelesai = \Carbon\Carbon::createFromFormat('H:i', $validatedData['waktu_selesai']);
            $durasi = $waktuMulai->diffInMinutes($waktuSelesai);

            $this->cbtRepository->update(array_merge($validatedData, ['durasi' => $durasi]), $id);

            return redirect()->route('admin.jadwal-cbt.index')->with('success', 'Jadwal ujian berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('admin.jadwal-cbt.index')->with('error', 'Jadwal ujian gagal diperbarui');
        }
    }

    public function destroy(string $encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $this->cbtRepository->delete($id);

        return redirect()->route('admin.jadwal-cbt.index')->with('success', 'Jadwal ujian berhasil dihapus');
    }
}
