<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AbsensiRequest;
use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(Request $request): View
    {
        $absensis = Absensi::with(['user.karyawan'])
            ->when($request->tanggal, fn($q) => $q->whereDate('tanggal', $request->tanggal))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('admin.absensi.index', compact('absensis'));
    }

    public function edit(Absensi $absensi): View
    {
        return view('admin.absensi.edit', compact('absensi'));
    }

    public function update(AbsensiRequest $request, Absensi $absensi): RedirectResponse
    {
        $absensi->update($request->validated());
        return redirect()->route('admin.absensi.index')->with('success', 'Absensi berhasil diupdate.');
    }

    public function destroy(Absensi $absensi): RedirectResponse
    {
        $absensi->delete();
        return redirect()->route('admin.absensi.index')->with('success', 'Absensi berhasil dihapus.');
    }
}