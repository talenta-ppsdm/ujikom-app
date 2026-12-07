<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\JadwalWawancaraRepository;

class JadwalWawancaraTimekeeperController extends Controller
{
    protected JadwalWawancaraRepository $jadwalWawancaraRepository;

    public function __construct(JadwalWawancaraRepository $jadwalWawancaraRepository)
    {
        $this->jadwalWawancaraRepository = $jadwalWawancaraRepository;
    }

    public function index()
    {
        $timekeeper = Auth::user()->timekeeper;
        $jadwalWawancara = $this->jadwalWawancaraRepository->getByTimekeeper($timekeeper->id)->get();
        return view('timekeeper.jadwalWawancara', compact('jadwalWawancara'));
    }
}
