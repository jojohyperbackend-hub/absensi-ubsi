<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Karyawan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-blue-700 text-white px-6 py-4 flex justify-between">
        <span class="font-bold">Absensi UBSI</span>
        <a href="{{ route('karyawan.index') }}" class="hover:underline">← Kembali</a>
    </nav>

    <div class="max-w-2xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Edit Karyawan</h2>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('karyawan.update', $karyawan) }}" class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $karyawan->user->name) }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username', $karyawan->user->username) }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password Baru (kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip', $karyawan->nip) }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama (Profil)</label>
                    <input type="text" name="nama" value="{{ old('nama', $karyawan->nama) }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $karyawan->jabatan) }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Departemen</label>
                    <input type="text" name="departemen" value="{{ old('departemen', $karyawan->departemen) }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">No. Telp</label>
                    <input type="text" name="no_telp" value="{{ old('no_telp', $karyawan->no_telp) }}" class="w-full border rounded px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    <option value="aktif" {{ $karyawan->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $karyawan->status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 font-semibold">
                Update
            </button>
        </form>
    </div>
</body>
</html>