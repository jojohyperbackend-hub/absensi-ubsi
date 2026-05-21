<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\QrToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function absen(string $token): View|RedirectResponse
    {
        $qrToken = QrToken::where('token', $token)->first();

        // Token tidak ditemukan
        if (!$qrToken) {
            return view('karyawan.absen', ['status' => 'invalid']);
        }

        // Token expired
        if ($qrToken->isExpired()) {
            return view('karyawan.absen', ['status' => 'expired']);
        }

        $user = auth()->user();

        // Sudah absen hari ini
        $sudahAbsen = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->exists();

        if ($sudahAbsen) {
            return view('karyawan.absen', ['status' => 'sudah_absen']);
        }

        // Tentukan status: terlambat jika check_in > 08:00
        $jamMasuk = now();
        $batasJam = today()->setTime(8, 0, 0);
        $status   = $jamMasuk->isAfter($batasJam) ? 'terlambat' : 'hadir';

        Absensi::create([
            'user_id'     => $user->id,
            'qr_token_id' => $qrToken->id,
            'tanggal'     => today(),
            'check_in'    => $jamMasuk->format('H:i:s'),
            'status'      => $status,
        ]);

        return view('karyawan.absen', ['status' => 'sukses', 'jam' => $jamMasuk->format('H:i')]);
    }

    public function riwayat(): View
    {
        $riwayat = Absensi::where('user_id', auth()->id())
            ->latest('tanggal')
            ->paginate(15);

        return view('karyawan.riwayat', compact('riwayat'));
    }
}