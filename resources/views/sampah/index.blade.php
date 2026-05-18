@extends('sampah.layout')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-3xl font-bold text-green-700">
            Data Sampah
        </h2>

        <p class="text-gray-600">
            Total Data: {{ $totalData }}
        </p>
    </div>

    <a href="/sampah/create"
       class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">
        + Tambah Data
    </a>
</div>

@if(session('success'))
<div class="bg-green-200 text-green-800 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<div class="bg-white shadow-lg rounded-xl overflow-hidden">
<table class="w-full">
    <thead class="bg-green-600 text-white">
        <tr>
            <th class="p-3">Nama</th>
            <th class="p-3">Jenis</th>
            <th class="p-3">Berat</th>
            <th class="p-3">Poin</th>
            <th class="p-3">Tanggal</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($sampahs as $s)
        <tr class="border-b">
            <td class="p-3">{{ $s->nama_warga }}</td>
            <td class="p-3">{{ $s->jenis_sampah }}</td>
            <td class="p-3">{{ $s->berat }} Kg</td>
            <td class="p-3">{{ $s->poin }}</td>
            <td class="p-3">{{ $s->tanggal_setor }}</td>

            <td class="p-3 flex gap-2">
                <a href="/sampah/{{ $s->id }}/edit"
                   class="bg-yellow-400 px-3 py-1 rounded">
                    Edit
                </a>

                <form action="/sampah/{{ $s->id }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button class="bg-red-500 text-white px-3 py-1 rounded">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endsection