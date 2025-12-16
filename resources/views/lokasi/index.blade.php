@extends('layouts.app')

@section('content')
<div class="p-6 text-white">

    <h2 class="text-xl font-bold mb-4">Data Lokasi Sensor</h2>

    <a href="{{ route('lokasi.create') }}"
       class="bg-blue-600 px-4 py-2 rounded text-white">
        Tambah Lokasi
    </a>

    <table class="w-full mt-4 border border-gray-600">
        <thead class="bg-gray-800">
            <tr>
                <th class="border p-2">Nama</th>
                <th class="border p-2">Kecamatan</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lokasi as $l)
            <tr class="hover:bg-gray-700">
                <td class="border p-2">{{ $l->nama_lokasi }}</td>
                <td class="border p-2">{{ $l->kecamatan }}</td>
                <td class="border p-2">
                    <a href="{{ route('lokasi.edit', $l->id) }}"
                       class="text-yellow-400">Edit</a>

                    <form action="{{ route('lokasi.destroy', $l->id) }}"
                          method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500 ml-2">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
