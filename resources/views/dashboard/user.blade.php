@extends('layouts.app')

@section('content')
<div class="p-6 text-white">

    <h1 class="text-2xl font-bold mb-6">
        Dashboard User
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Buat Laporan -->
        <div class="bg-gray-800 p-5 rounded shadow">
            <h2 class="text-lg font-semibold mb-2">Buat Laporan</h2>
            <p class="text-gray-400 mb-4">
                Laporkan kondisi banjir di wilayah anda
            </p>
            <a href="/laporan/create"
               class="inline-block bg-blue-600 px-4 py-2 rounded">
                Tambah Laporan
            </a>
        </div>

        <!-- Riwayat -->
        <div class="bg-gray-800 p-5 rounded shadow">
            <h2 class="text-lg font-semibold mb-2">Riwayat Laporan</h2>
            <p class="text-gray-400 mb-4">
                Lihat laporan yang pernah anda buat
            </p>
            <a href="/laporan"
               class="inline-block bg-green-600 px-4 py-2 rounded">
                Lihat Laporan
            </a>
        </div>

    </div>
</div>
@endsection
