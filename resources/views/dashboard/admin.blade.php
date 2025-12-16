@extends('layouts.app')

@section('content')
<div class="p-6 text-white">

    <h1 class="text-2xl font-bold mb-6">
        Dashboard Admin
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Lokasi Sensor -->
        <div class="bg-gray-800 p-5 rounded shadow">
            <h2 class="text-lg font-semibold mb-2">Lokasi Sensor</h2>
            <p class="text-gray-400 mb-4">
                Kelola titik lokasi sensor banjir
            </p>
            <a href="/lokasi"
               class="inline-block bg-blue-600 px-4 py-2 rounded">
                Kelola Lokasi
            </a>
        </div>

        <!-- Laporan -->
        <div class="bg-gray-800 p-5 rounded shadow">
            <h2 class="text-lg font-semibold mb-2">Laporan Banjir</h2>
            <p class="text-gray-400 mb-4">
                Lihat dan kelola semua laporan
            </p>
            <a href="/laporan"
               class="inline-block bg-green-600 px-4 py-2 rounded">
                Data Laporan
            </a>
        </div>

        <!-- Info -->
        <div class="bg-gray-800 p-5 rounded shadow">
            <h2 class="text-lg font-semibold mb-2">Sistem</h2>
            <p class="text-gray-400">
                SmartFlood Kabupaten Bandung
            </p>
        </div>

    </div>
</div>
@endsection
