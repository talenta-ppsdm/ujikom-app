<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardTimekeeperController extends Controller
{
    public function index(){
        return view('timekeeper.beranda');
    }
}
