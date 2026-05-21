<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user          = auth()->user();
        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();

        return view('karyawan.dashboard', compact('absensiHariIni'));
    }
}