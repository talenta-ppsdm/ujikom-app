<?php

namespace App\Http\Controllers;

use App\Enums\StatusJadwalCbtEnum;
use App\Enums\StatusJadwalWawancaraEnum;
use Illuminate\Http\Request;
use App\Repositories\JadwalWawancaraRepository;
use Illuminate\Support\Facades\Auth;

class DashboardTimekeeperController extends Controller
{
    protected JadwalWawancaraRepository $jadwalWawancaraRepository;

    public function __construct(JadwalWawancaraRepository $jadwalWawancaraRepository)
    {
        $this->jadwalWawancaraRepository = $jadwalWawancaraRepository;
    }

    public function index(){
        $timekeeper = Auth::user()->timekeeper;

        $stats = [
            [
                'label' => 'Total Peserta Hari Ini',
                'value' => $this->jadwalWawancaraRepository->getTodayScheduleByTimekeeper($timekeeper->id)->get()->count(),
                'icon' => 'bi-people-fill',
                'link' => route('timekeeper.jadwal-wawancara.index'),
                'link_label' => 'Lihat semua jadwal',
            ],
            [
                'label' => 'Belum Selesai Wawancara',
                'value' => $this->jadwalWawancaraRepository->getTodayScheduleByTimekeeperAndStatus($timekeeper->id, StatusJadwalWawancaraEnum::TERJADWAL->value)->get()->count(),
                'icon' => 'bi-hourglass-split',
                'link' => route('timekeeper.jadwal-wawancara.index'),
                'link_label' => 'Lihat semua jadwal',
            ],
            [
                'label' => 'Selesai Wawancara',
                'value' => $this->jadwalWawancaraRepository->getTodayScheduleByTimekeeperAndStatus($timekeeper->id, StatusJadwalWawancaraEnum::MENUNGGU_HASIL->value)->get()->count(),
                'icon' => 'bi-check2-circle',
                'link' => route('timekeeper.jadwal-wawancara.index'),
                'link_label' => 'Lihat semua jadwal',
            ]
        ];

        $todaySchedule = $this->jadwalWawancaraRepository->getTodayScheduleByTimekeeper($timekeeper->id)->get();  

        return view('timekeeper.beranda', compact('stats', 'todaySchedule'));
    }
}
