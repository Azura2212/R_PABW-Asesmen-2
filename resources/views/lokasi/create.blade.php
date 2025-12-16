@extends('layouts.app')

@section('content')
<h2>Tambah Lokasi</h2>

<form method="POST" action="{{ route('lokasi.store') }}">
    @csrf
    <input type="text" name="nama_lokasi" placeholder="Nama Lokasi">
    <input type="text" name="kecamatan" placeholder="Kecamatan">
    <textarea name="deskripsi" placeholder="Deskripsi"></textarea>
    <button>Simpan</button>
</form>
@endsection
