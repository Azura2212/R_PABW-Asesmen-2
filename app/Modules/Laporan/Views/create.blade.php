@extends('layouts.app')

@section('content')
<div class="p-6 text-white max-w-xl">

    <h2 class="text-xl font-bold mb-4">Buat Laporan Banjir</h2>

    <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data">
        @csrf

        <select name="lokasi_sensor_id" class="w-full p-2 mb-3 bg-gray-800">
            @foreach($lokasi as $l)
                <option value="{{ $l->id }}">{{ $l->nama_lokasi }}</option>
            @endforeach
        </select>

        <input type="number" name="ketinggian_air" placeholder="Ketinggian Air (cm)"
               class="w-full p-2 mb-3 bg-gray-800">

        <input type="text" name="status_risiko" placeholder="Status Risiko"
               class="w-full p-2 mb-3 bg-gray-800">

        <textarea name="deskripsi" placeholder="Deskripsi"
                  class="w-full p-2 mb-3 bg-gray-800"></textarea>

        <input type="file" name="foto_bukti"
               class="w-full mb-4">

        <button class="bg-blue-600 px-4 py-2 rounded">
            Simpan
        </button>
    </form>

</div>
@endsection
