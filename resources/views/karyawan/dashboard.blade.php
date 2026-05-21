<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Karyawan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-green-700 text-white px-6 py-4 flex justify-between">
        <span class="font-bold">Absensi UBSI</span>
        <div class="flex gap-4">
            <a href="{{ route('karyawan.riwayat') }}" class="hover:underline">Riwayat</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button class="hover:underline">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-lg mx-auto p-6">
        <h2 class="text-2xl font-bold mb-2">Halo, {{ auth()->user()->name }} 👋</h2>
        <p class="text-gray-500 mb-6">{{ now()->translatedFormat('l, d F Y') }}</p>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-lg mb-3">Status Absensi Hari Ini</h3>

            @if($absensiHariIni)
                <div class="flex items-center gap-3">
                    <span class="text-4xl">✅</span>
                    <div>
                        <p class="font-semibold text-green-600">Sudah Absen</p>
                        <p class="text-sm text-gray-500">Check in: {{ $absensiHariIni->check_in }}</p>
                        <p class="text-sm text-gray-500">Status:
                            <span class="font-medium {{ $absensiHariIni->status === 'hadir' ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ ucfirst($absensiHariIni->status) }}
                            </span>
                        </p>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-3">
                    <span class="text-4xl">⏳</span>
                    <div>
                        <p class="font-semibold text-red-500">Belum Absen</p>
                        <p class="text-sm text-gray-500">Scan QR Code dari admin untuk absen.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>