<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Absensi UBSI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-blue-700 text-white px-6 py-4 flex justify-between items-center">
        <span class="font-bold text-lg">Absensi UBSI - Admin</span>
        <div class="flex gap-4">
            <a href="{{ route('karyawan.index') }}" class="hover:underline">Karyawan</a>
            <a href="{{ route('admin.absensi.index') }}" class="hover:underline">Absensi</a>
            <a href="{{ route('admin.qrcode.index') }}" class="hover:underline">QR Code</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button class="hover:underline">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Dashboard</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <p class="text-3xl font-bold text-blue-600">{{ $totalKaryawan }}</p>
                <p class="text-gray-500 mt-1">Total Karyawan Aktif</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <p class="text-3xl font-bold text-green-600">{{ $totalHadir }}</p>
                <p class="text-gray-500 mt-1">Hadir Hari Ini</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <p class="text-3xl font-bold text-red-500">{{ $totalTerlambat }}</p>
                <p class="text-gray-500 mt-1">Terlambat Hari Ini</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <p class="font-semibold">Status QR Code Hari Ini:</p>
            @if($qrAktif)
                <p class="text-green-600 mt-1">✅ QR Code aktif — expired: {{ $qrAktif->expired_at->format('H:i') }}</p>
            @else
                <p class="text-red-500 mt-1">❌ Belum ada QR Code untuk hari ini.
                    <a href="{{ route('admin.qrcode.index') }}" class="text-blue-600 underline">Generate sekarang</a>
                </p>
            @endif
        </div>
    </div>
</body>
</html>