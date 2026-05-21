<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QR Code Absensi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-blue-700 text-white px-6 py-4 flex justify-between">
        <span class="font-bold">Absensi UBSI</span>
        <a href="{{ route('admin.dashboard') }}" class="hover:underline">← Dashboard</a>
    </nav>

    <div class="max-w-lg mx-auto p-6 text-center">
        <h2 class="text-2xl font-bold mb-2">QR Code Absensi</h2>
        <p class="text-gray-500 mb-6">{{ now()->translatedFormat('l, d F Y') }}</p>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        @if($qrToken && $qrCode)
            <div class="bg-white rounded-lg shadow p-6 inline-block mb-4">
                {!! $qrCode !!}
            </div>
            <p class="text-sm text-gray-500 mb-2">Token: <code>{{ $qrToken->token }}</code></p>
            <p class="text-sm text-gray-500 mb-6">Expired: {{ $qrToken->expired_at->format('H:i') }} WIB</p>
        @else
            <div class="bg-white rounded-lg shadow p-10 mb-6">
                <p class="text-gray-400 text-lg">Belum ada QR Code untuk hari ini.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.qrcode.generate') }}">
            @csrf
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                {{ $qrToken ? '🔄 Regenerate QR Code' : '✨ Generate QR Code' }}
            </button>
        </form>
    </div>
</body>
</html>