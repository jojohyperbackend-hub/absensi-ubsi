<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Absensi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-green-700 text-white px-6 py-4 flex justify-between">
        <span class="font-bold">Absensi UBSI</span>
        <a href="{{ route('karyawan.dashboard') }}" class="hover:underline">← Dashboard</a>
    </nav>

    <div class="max-w-2xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Riwayat Absensi</h2>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Check In</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $r)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $r->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $r->check_in }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs {{ $r->status === 'hadir' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($r->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-4 py-6 text-center text-gray-400">Belum ada riwayat absensi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $riwayat->links() }}</div>
    </div>
</body>
</html>