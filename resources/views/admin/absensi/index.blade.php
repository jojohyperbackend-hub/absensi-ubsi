<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-blue-700 text-white px-6 py-4 flex justify-between">
        <span class="font-bold">Absensi UBSI</span>
        <a href="{{ route('admin.dashboard') }}" class="hover:underline">← Dashboard</a>
    </nav>

    <div class="max-w-6xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Laporan Absensi</h2>

        <form method="GET" class="flex gap-3 mb-6">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                class="border rounded px-3 py-2">
            <select name="status" class="border rounded px-3 py-2">
                <option value="">Semua Status</option>
                <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
            </select>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
            <a href="{{ route('admin.absensi.index') }}" class="px-4 py-2 border rounded">Reset</a>
        </form>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Check In</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensis as $a)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $a->user->karyawan->nama ?? $a->user->name }}</td>
                        <td class="px-4 py-3">{{ $a->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $a->check_in }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs {{ $a->status === 'hadir' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($a->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('admin.absensi.edit', $a) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.absensi.destroy', $a) }}"
                                onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">Belum ada data absensi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $absensis->links() }}</div>
    </div>
</body>
</html>