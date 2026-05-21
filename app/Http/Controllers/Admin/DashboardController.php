<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\QrToken;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalKaryawan  = Karyawan::where('status', 'aktif')->count();
        $totalHadir     = Absensi::whereDate('tanggal', today())->count();
        $totalTerlambat = Absensi::whereDate('tanggal', today())->where('status', 'terlambat')->count();
        $qrAktif        = QrToken::whereDate('tanggal', today())->where('is_active', true)->first();

        return view('admin.dashboard', compact(
            'totalKaryawan',
            'totalHadir',
            'totalTerlambat',
            'qrAktif'
        ));
    }
}