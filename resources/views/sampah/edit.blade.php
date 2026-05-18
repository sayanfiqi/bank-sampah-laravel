@extends('sampah.layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-lg">

<h2 class="text-2xl font-bold text-yellow-600 mb-6">
    Edit Data Sampah
</h2>

<form action="/sampah/{{ $sampah->id }}" method="POST">

@csrf
@method('PUT')

<div class="mb-4">
    <label>Nama Warga</label>
    <input type="text"
           name="nama_warga"
           value="{{ $sampah->nama_warga }}"
           class="w-full border p-3 rounded">
</div>

<div class="mb-4">
    <label>Jenis Sampah</label>
    <input type="text"
           name="jenis_sampah"
           value="{{ $sampah->jenis_sampah }}"
           class="w-full border p-3 rounded">
</div>

<div class="mb-4">
    <label>Berat</label>
    <input type="number"
           step="0.01"
           name="berat"
           value="{{ $sampah->berat }}"
           class="w-full border p-3 rounded">
</div>

<div class="mb-4">
    <label>Poin</label>
    <input type="number"
           name="poin"
           value="{{ $sampah->poin }}"
           class="w-full border p-3 rounded">
</div>

<div class="mb-4">
    <label>Tanggal Setor</label>
    <input type="date"
           name="tanggal_setor"
           value="{{ $sampah->tanggal_setor }}"
           class="w-full border p-3 rounded">
</div>

<div class="mb-4">
    <label>Alamat</label>
    <textarea name="alamat"
              class="w-full border p-3 rounded">{{ $sampah->alamat }}</textarea>
</div>

<button class="bg-yellow-500 text-white px-6 py-3 rounded-lg">
    Update
</button>

</form>

</div>

@endsection