<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Absensi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-blue-700 text-white px-6 py-4 flex justify-between">
        <span class="font-bold">Absensi UBSI</span>
        <a href="{{ route('admin.absensi.index') }}" class="hover:underline">← Kembali</a>
    </nav>

    <div class="max-w-lg mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Edit Absensi</h2>

        <form method="POST" action="{{ route('admin.absensi.update', $absensi) }}" class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $absensi->tanggal->format('Y-m-d')) }}" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Check In</label>
                <input type="time" name="check_in" value="{{ old('check_in', $absensi->check_in) }}" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    <option value="hadir" {{ $absensi->status === 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="terlambat" {{ $absensi->status === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 font-semibold">Update</button>
        </form>
    </div>
</body>
</html>