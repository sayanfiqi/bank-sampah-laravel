@extends('sampah.layout')

@section('content')

<div class="bg-white rounded-2xl shadow-lg p-10 text-center">

    <h1 class="text-5xl font-bold text-green-700 mb-4">
        Selamat Datang di Bank Sampah Digital
    </h1>

    <p class="text-gray-600 text-lg mb-8">
        Aplikasi pengelolaan bank sampah untuk mendukung lingkungan yang lebih bersih, sehat, dan berkelanjutan.
    </p>

    <div class="grid md:grid-cols-3 gap-6 mt-10">

        <div class="bg-green-100 p-6 rounded-xl shadow">
            <h2 class="text-2xl font-bold text-green-700 mb-2">
                Kelola Sampah
            </h2>
            <p class="text-gray-600">
                Tambahkan, edit, dan hapus data sampah masyarakat.
            </p>
        </div>

        <div class="bg-green-100 p-6 rounded-xl shadow">
            <h2 class="text-2xl font-bold text-green-700 mb-2">
                Lingkungan Bersih
            </h2>
            <p class="text-gray-600">
                Mendukung pengurangan limbah demi lingkungan sehat.
            </p>
        </div>

        <div class="bg-green-100 p-6 rounded-xl shadow">
            <h2 class="text-2xl font-bold text-green-700 mb-2">
                Sistem Modern
            </h2>
            <p class="text-gray-600">
                Dibangun menggunakan Laravel, Tailwind CSS, dan MySQL.
            </p>
        </div>

    </div>

    <div class="mt-10">
        <a href="/sampah"
           class="bg-green-600 text-white px-8 py-3 rounded-xl hover:bg-green-700 transition">
            Kelola Data Sampah
        </a>
    </div>

</div>

@endsection