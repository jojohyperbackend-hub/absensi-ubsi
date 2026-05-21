<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-lg shadow p-8 max-w-sm w-full text-center">

        @if($status === 'sukses')
            <span class="text-5xl">✅</span>
            <h2 class="text-xl font-bold text-green-600 mt-3">Absensi Berhasil!</h2>
            <p class="text-gray-500 mt-2">Check in tercatat pukul <strong>{{ $jam }}</strong> WIB</p>

        @elseif($status === 'sudah_absen')
            <span class="text-5xl">ℹ️</span>
            <h2 class="text-xl font-bold text-blue-600 mt-3">Sudah Absen</h2>
            <p class="text-gray-500 mt-2">Kamu sudah melakukan absensi hari ini.</p>

        @elseif($status === 'expired')
            <span class="text-5xl">⏰</span>
            <h2 class="text-xl font-bold text-red-500 mt-3">QR Code Expired</h2>
            <p class="text-gray-500 mt-2">Token sudah tidak berlaku. Minta admin generate QR baru.</p>

        @elseif($status === 'invalid')
            <span class="text-5xl">❌</span>
            <h2 class="text-xl font-bold text-red-600 mt-3">Token Tidak Valid</h2>
            <p class="text-gray-500 mt-2">QR Code tidak dikenali oleh sistem.</p>
        @endif

        <a href="{{ route('karyawan.dashboard') }}"
            class="mt-6 inline-block bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>