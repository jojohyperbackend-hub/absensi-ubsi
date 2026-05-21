<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KaryawanRequest;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    public function index(): View
    {
        $karyawans = Karyawan::with('user')->latest()->paginate(10);
        return view('admin.karyawan.index', compact('karyawans'));
    }

    public function create(): View
    {
        return view('admin.karyawan.create');
    }

    public function store(KaryawanRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role'     => 'karyawan',
            ]);

            Karyawan::create([
                'user_id'    => $user->id,
                'nip'        => $request->nip,
                'nama'       => $request->nama,
                'jabatan'    => $request->jabatan,
                'departemen' => $request->departemen,
                'no_telp'    => $request->no_telp,
                'status'     => $request->status,
            ]);
        });

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Karyawan $karyawan): View
    {
        return view('admin.karyawan.edit', compact('karyawan'));
    }

    public function update(KaryawanRequest $request, Karyawan $karyawan): RedirectResponse
    {
        DB::transaction(function () use ($request, $karyawan) {
            $userData = [
                'name'     => $request->name,
                'username' => $request->username,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $karyawan->user->update($userData);

            $karyawan->update([
                'nip'        => $request->nip,
                'nama'       => $request->nama,
                'jabatan'    => $request->jabatan,
                'departemen' => $request->departemen,
                'no_telp'    => $request->no_telp,
                'status'     => $request->status,
            ]);
        });

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diupdate.');
    }

    public function destroy(Karyawan $karyawan): RedirectResponse
    {
        $karyawan->user->delete();
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}