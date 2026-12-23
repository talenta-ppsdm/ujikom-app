<?php

namespace App\Http\Controllers;

use App\Enums\StatusJadwalWawancaraEnum;
use App\Enums\StatusPemberkasanEnum;
use App\Enums\StatusUjianEnum;
use App\Models\Peserta;
use App\Repositories\JadwalUjianRepository;
use App\Repositories\JadwalWawancaraRepository;
use App\Repositories\PemberkasanRepository;
use App\Repositories\PengujiRepository;
use App\Repositories\TimekeeperRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class JadwalWawancaraController extends Controller
{
    protected JadwalWawancaraRepository $jadwalWawancaraRepository;
    protected PengujiRepository $pengujiRepository;
    protected JadwalUjianRepository $jadwalUjianRepository;
    protected PemberkasanRepository $pemberkasanRepository;
    protected TimekeeperRepository $timekeeperRepository;

    public function __construct(JadwalWawancaraRepository $jadwalWawancaraRepository,
        PengujiRepository $pengujiRepository,
        JadwalUjianRepository $jadwalUjianRepository,
        PemberkasanRepository $pemberkasanRepository,
        TimekeeperRepository $timekeeperRepository)
    {
        $this->jadwalWawancaraRepository = $jadwalWawancaraRepository;
        $this->pengujiRepository = $pengujiRepository;
        $this->jadwalUjianRepository = $jadwalUjianRepository;
        $this->pemberkasanRepository = $pemberkasanRepository;
        $this->timekeeperRepository = $timekeeperRepository;
    }

    public function index()
    {
        $wawancara = $this->jadwalWawancaraRepository->all();

        $activeJadwalUjian = $this->jadwalUjianRepository->getActiveSchedule();
        $matrixWawancara = $activeJadwalUjian
            ? $this->jadwalWawancaraRepository
                ->getByJadwalUjian($activeJadwalUjian->id)
                ->with(['peserta', 'penguji'])
                ->get()
            : collect();
        $matrixSesi = $matrixWawancara
            ->unique('tanggal')
            ->sortBy('tanggal')
            ->values();

        $oldPesertaId = old('peserta_id');
        $oldPeserta = is_scalar($oldPesertaId) && $oldPesertaId !== ''
            ? Peserta::query()->select('id', 'nama', 'nip', 'email')->find($oldPesertaId)
            : null;
        $penguji = $this->pengujiRepository->all([
            'id',
            'nama',
            'nip',
        ]);
        $timekeeper = $this->timekeeperRepository->all([
            'id',
            'nama',
            'nip',
        ]);

        return view('/admin/jadwalWawancara', compact(
            'wawancara',
            'oldPeserta',
            'penguji',
            'timekeeper',
            'activeJadwalUjian',
            'matrixWawancara',
            'matrixSesi'
        ));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'peserta_id'        => 'required|exists:peserta,id',
            'penguji_id'        => 'required|exists:penguji,id',
            'tanggal'           => 'required|date',
            'jam_mulai'         => 'required|date_format:H:i',
            'jam_selesai'       => 'required|date_format:H:i|after:jam_mulai',
            'metode'            => 'required',
            'lokasi_link'       => 'required',
            'jadwal_ujian_id'   => 'required|exists:jadwal_ujian,id',
            'timekeeper_id'     => 'required|exists:timekeeper,id',
            ],[
                'jam_selesai.after'      => 'Jam selesai harus lebih besar daripada jam mulai',
                'jadwal_ujian_id.exists' => 'Jadwal ujian tidak ditemukan',
                'timekeeper_id.exists'   => 'Data Timekeeper tidak ditemukan',
                'penguji_id.exists'      => 'Data Penguji tidak ditemukan',
                'peserta_id.exists'      => 'Data Peserta tidak ditemukan',
            ]);

        try {
            // Handling jadwal ujian
            $activeJadwalUjian = $this->jadwalUjianRepository->find($validateData['jadwal_ujian_id']);
            $pemberkasan = $this->pemberkasanRepository->getByPesertaAndSchedule($validateData['peserta_id'], $activeJadwalUjian->id)->first();

            if(!$pemberkasan){
                return back()->withInput()->withErrors([
                    'error' => 'Peserta belum melakukan pemberkasan pada jadwal ujian ini'
                ]);
            }elseif ($activeJadwalUjian->id === $pemberkasan->jadwal_ujian_id) {
                $this->jadwalWawancaraRepository->create(array_merge($validateData,[
                    'status'            => StatusJadwalWawancaraEnum::TERJADWAL->value
                ]));
            }else {
                return back()->withInput()->withErrors([
                    'error' => 'Terjadi kesalahan input'
                ]);
            }
        }catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'error' => $e->getMessage()
            ]);
        }

        return redirect()->route('admin.jadwal-wawancara.index')->with('success', 'Jadwal wawancara berhasil ditambahkan');
    }

    public function update(Request $request, string $encryptedId)
    {
        $validateData = $request->validate([
            'peserta_id'    => 'required|exists:peserta,id',
            'penguji_id'    => 'required|exists:penguji,id',
            'tanggal'       => 'required|date',
            'jam_mulai'     => 'required|date_format:H:i',
            'jam_selesai'   => 'required|date_format:H:i|after:jam_mulai',
            'metode'        => 'required',
            'lokasi_link'   => 'required',
            'timekeeper_id' => 'required|exists:timekeeper,id',
        ],[
            'jam_selesai.after' => 'Jam selesai harus lebih besar daripada jam mulai',
        ]);
        
        try {
            $id = Crypt::decrypt($encryptedId);

            $jadwalWawancara = $this->jadwalWawancaraRepository->find($id);
            $jadwalWawancara->update($validateData);
        }catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'error' => $e->getMessage()
            ]);
        }

        return redirect()->route('admin.jadwal-wawancara.index')->with('success', 'Jadwal wawancara berhasil ditambahkan');
    }

    public function destroy(string $encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $this->jadwalWawancaraRepository->delete($id);

        return redirect()->route('admin.jadwal-wawancara.index')->with('success', 'Jadwal wawancara berhasil dihapus');
    }
}
