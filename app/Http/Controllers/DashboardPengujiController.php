<?php

namespace App\Http\Controllers;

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
        $user = Auth::user();

        $stats = [
            'label' => 'Total Jadwal Wawancara',
        ];

        $jadwalWawancara = $this->jadwalWawancaraRepository->getByPenguji($user->id);

        return view('penguji.beranda', compact('jadwalWawancara'));
    }
}
