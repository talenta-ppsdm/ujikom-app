<?php

namespace App\Http\Controllers;

use App\Enums\StatusJadwalWawancaraEnum;
use App\Repositories\JadwalWawancaraRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardPengujiController extends Controller
{
    protected JadwalWawancaraRepository $jadwalWawancaraRepository;

    public function __construct(JadwalWawancaraRepository $jadwalWawancaraRepository)
    {
        $this->jadwalWawancaraRepository = $jadwalWawancaraRepository;
    }

    public function index(){
        $penguji = Auth::user()->penguji;

        $stats = [
            [
                'label' => 'Jadwal Mendatang',
                'value' => $this->jadwalWawancaraRepository->getByPengujiAndStatus($penguji->id, StatusJadwalWawancaraEnum::TERJADWAL->value)->get()->count(),
                'icon' => 'bi-calendar-check',
                'link' => route('penguji.jadwal-wawancara.index'),
                'link_label' => 'Lihat semua jadwal',
            ],
            [
                'label' => 'Jadwal Selesai',
                'value' => $this->jadwalWawancaraRepository->getByPengujiAndStatus($penguji->id, StatusJadwalWawancaraEnum::SELESAI->value)->get()->count(),
                'icon' => 'bi-check-circle',
                'link' => route('penguji.jadwal-wawancara.index'),
                'link_label' => 'Lihat semua jadwal',
            ],
            [
                'label' => 'Total Wawancara Ujikom',
                'value' => $this->jadwalWawancaraRepository->getByPenguji($penguji->id)->get()->count(),
                'icon' => 'bi-clipboard',
                'link' => route('penguji.jadwal-wawancara.index'),
                'link_label' => 'Lihat semua jadwal',
            ]
        ];

        $todaySchedule = $this->jadwalWawancaraRepository->getTodayScheduleByPenguji($penguji->id)->get();  

        return view('penguji.beranda', compact(
            'stats',
            'todaySchedule'
        ));
    }
}
