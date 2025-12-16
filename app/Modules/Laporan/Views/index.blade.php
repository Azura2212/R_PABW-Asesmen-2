@extends('layouts.app')

@section('content')
<div class="p-6 text-white">

    <h2 class="text-xl font-bold mb-4">Data Laporan Banjir</h2>

    <table class="w-full border border-gray-700">
        <thead class="bg-gray-800">
            <tr>
                <th class="p-2 border">Lokasi</th>
                <th class="p-2 border">Ketinggian</th>
                <th class="p-2 border">Risiko</th>
                <th class="p-2 border">Foto</th>
                @if(auth()->user()->role === 'admin')
                    <th class="p-2 border">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            
            @foreach($laporan as $l)
                <tr id="laporan-{{ $l->id }}">
                    <td class="border p-2">{{ $l->lokasiSensor->nama_lokasi }}</td>
                    <td class="border p-2">{{ $l->ketinggian_air }}</td>
                    <td class="border p-2">{{ $l->status_risiko }}</td>
                    <td class="border p-2">
                        @if($l->foto_bukti)
                            <a href="{{ asset('storage/'.$l->foto_bukti) }}" target="_blank">Lihat</a>
                        @endif
                    </td>
                    @if(auth()->check() && auth()->user()->role === 'admin')
                    <td class="border p-2">
                        <button onclick="hapusLaporan({{ $l->getKey() }}) " class="text-red-500">
                            Hapus
                        </button>
                    </td>
                    @endif
                </tr>
                @endforeach
        </tbody>
    </table>

</div>

<script>
function hapusLaporan(id) {
    if (!confirm('Yakin hapus laporan ini?')) return;

    fetch(`/laporan/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('Gagal');
        return res.json();
    })
    .then(data => {
        document.getElementById(`laporan-${id}`).remove();
    })
    .catch(err => {
        alert('Gagal hapus laporan');
    });
}
</script>

@endsection
