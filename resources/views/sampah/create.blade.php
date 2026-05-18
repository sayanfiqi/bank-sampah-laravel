@extends('sampah.layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-lg">

<h2 class="text-2xl font-bold text-green-700 mb-6">
    Tambah Data Sampah
</h2>

<form action="/sampah" method="POST">
@csrf

<div class="mb-4">
    <label>Nama Warga</label>
    <input type="text"
           name="nama_warga"
           class="w-full border p-3 rounded">
</div>

<div class="mb-4">
    <label>Jenis Sampah</label>
    <input type="text"
           name="jenis_sampah"
           class="w-full border p-3 rounded">
</div>

<div class="mb-4">
    <label>Berat</label>
    <input type="number"
           step="0.01"
           name="berat"
           class="w-full border p-3 rounded">
</div>

<div class="mb-4">
    <label>Poin</label>
    <input type="number"
           name="poin"
           class="w-full border p-3 rounded">
</div>

<div class="mb-4">
    <label>Tanggal Setor</label>
    <input type="date"
           name="tanggal_setor"
           class="w-full border p-3 rounded">
</div>

<div class="mb-4">
    <label>Alamat</label>
    <textarea name="alamat"
              class="w-full border p-3 rounded"></textarea>
</div>

<button class="bg-green-600 text-white px-6 py-3 rounded-lg">
    Simpan
</button>

</form>

</div>

@endsection