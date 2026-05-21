<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QrToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    public function index(): View
    {
        $qrToken = QrToken::whereDate('tanggal', today())
            ->where('is_active', true)
            ->first();

        $qrCode = null;

        if ($qrToken) {
            $url    = route('karyawan.absen', $qrToken->token);
            $qrCode = QrCode::size(300)->generate($url);
        }

        return view('admin.qrcode.index', compact('qrToken', 'qrCode'));
    }

    public function generate(): RedirectResponse
    {
        // Nonaktifkan token lama hari ini
        QrToken::whereDate('tanggal', today())->update(['is_active' => false]);

        // Buat token baru
        QrToken::create([
            'token'      => Str::uuid(),
            'tanggal'    => today(),
            'expired_at' => today()->endOfDay(),
            'is_active'  => true,
        ]);

        return redirect()->route('admin.qrcode.index')->with('success', 'QR Code berhasil digenerate.');
    }
}