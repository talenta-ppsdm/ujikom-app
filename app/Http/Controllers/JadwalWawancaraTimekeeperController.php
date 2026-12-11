<?php

namespace App\Http\Controllers;

use App\Enums\StatusPemberkasanEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\JadwalWawancaraRepository;
use App\Repositories\PemberkasanRepository;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class JadwalWawancaraTimekeeperController extends Controller
{
    protected JadwalWawancaraRepository $jadwalWawancaraRepository;
    protected PemberkasanRepository $pemberkasanRepository;

    public function __construct(
        JadwalWawancaraRepository $jadwalWawancaraRepository,
        PemberkasanRepository $pemberkasanRepository
    )
    {
        $this->jadwalWawancaraRepository = $jadwalWawancaraRepository;
        $this->pemberkasanRepository = $pemberkasanRepository;
    }

    public function index()
    {
        $timekeeper = Auth::user()->timekeeper;
        $jadwalWawancara = $this->jadwalWawancaraRepository->getByTimekeeper($timekeeper->id)->get();
        return view('timekeeper.jadwalWawancara', compact('jadwalWawancara'));
    }

    public function edit(string $jadwalWawancaraId)
    {
        $id = Crypt::decrypt($jadwalWawancaraId);
        $jadwalWawancara = $this->jadwalWawancaraRepository->find($id);
        $peserta = $jadwalWawancara->peserta;
        $pemberkasan = $this->pemberkasanRepository->getByPesertaAndScheduleWithStatus($peserta->id, $jadwalWawancara->jadwalUjian->id, StatusPemberkasanEnum::SUBMIT_PORTOFOLIO->value);
        $jadwalUjian = $jadwalWawancara->jadwalUjian;

        return view('timekeeper.detailJadwalWawancara', compact(
            'jadwalWawancara',
            'peserta',
            'pemberkasan',
            'jadwalUjian'
        ));
    }

    public function verifAttendace(Request $request, string $jadwalWawancaraId)
    {
        $id = Crypt::decrypt($jadwalWawancaraId);
        $jadwalWawancara = $this->jadwalWawancaraRepository->find($id);

        abort_unless(
            (int) $jadwalWawancara->timekeeper_id === (int) Auth::user()->timekeeper?->id,
            403
        );

        $validated = $request->validate([
            'kehadiran_penguji' => ['required', 'in:hadir,tidak hadir'],
            'kehadiran_peserta' => ['required', 'in:hadir,tidak hadir'],
            'jam_mulai_aktual' => ['required', 'date_format:H:i'],
            'jam_selesai_aktual' => ['required', 'date_format:H:i'],
            'dokumentasi' => ['nullable', 'array', 'max:10'],
            'dokumentasi.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $disk = Storage::disk('public');
        $uploadedPaths = [];

        try {
            foreach ($request->file('dokumentasi', []) as $foto) {
                $path = $foto->store('wawancara/dokumentasi', 'public');

                if ($path === false) {
                    throw new \RuntimeException('Foto dokumentasi gagal disimpan.');
                }

                $uploadedPaths[] = $path;
            }

            $jadwalWawancara->fill([
                'kehadiran_penguji' => $validated['kehadiran_penguji'],
                'kehadiran_peserta' => $validated['kehadiran_peserta'],
                'jam_mulai_aktual' => $validated['jam_mulai_aktual'],
                'jam_selesai_aktual' => $validated['jam_selesai_aktual'],
                'dokumentasi' => array_merge($jadwalWawancara->dokumentasi ?? [], $uploadedPaths),
            ]);
            $jadwalWawancara->save();
        } catch (\Throwable $exception) {
            $disk->delete($uploadedPaths);
            throw $exception;
        }

        return redirect()
            ->route('timekeeper.jadwal-wawancara.edit', $jadwalWawancaraId)
            ->with('success', 'Verifikasi kehadiran dan dokumentasi berhasil disimpan.');
    }
}
