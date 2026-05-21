<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensi;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Karyawan\DashboardController as KaryawanDashboard;
use App\Http\Controllers\Karyawan\AbsensiController as KaryawanAbsensi;

Route::get('/', fn() => redirect()->route('login'));

require __DIR__.'/auth.php';

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');

    Route::resource('karyawan', KaryawanController::class)->except(['show']);

    Route::get('/absensi', [AdminAbsensi::class, 'index'])->name('admin.absensi.index');
    Route::get('/absensi/{absensi}/edit', [AdminAbsensi::class, 'edit'])->name('admin.absensi.edit');
    Route::put('/absensi/{absensi}', [AdminAbsensi::class, 'update'])->name('admin.absensi.update');
    Route::delete('/absensi/{absensi}', [AdminAbsensi::class, 'destroy'])->name('admin.absensi.destroy');

    Route::get('/qrcode', [QrCodeController::class, 'index'])->name('admin.qrcode.index');
    Route::post('/qrcode/generate', [QrCodeController::class, 'generate'])->name('admin.qrcode.generate');
});

// Karyawan Routes
Route::prefix('karyawan')->middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/dashboard', [KaryawanDashboard::class, 'index'])->name('karyawan.dashboard');
    Route::get('/riwayat', [KaryawanAbsensi::class, 'riwayat'])->name('karyawan.riwayat');
});

// Absen via QR (auth karyawan)
Route::get('/absen/{token}', [KaryawanAbsensi::class, 'absen'])
    ->middleware(['auth', 'role:karyawan'])
    ->name('karyawan.absen');