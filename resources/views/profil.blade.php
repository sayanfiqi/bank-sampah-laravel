@extends('sampah.layout')

@section('content')

<div class="bg-white rounded-2xl shadow-lg p-10">

    <h1 class="text-4xl font-bold text-green-700 mb-6">
        Profil Aplikasi
    </h1>

    <p class="text-gray-700 leading-8 text-lg">
        Bank Sampah Digital adalah aplikasi berbasis web yang bertujuan membantu masyarakat dalam mengelola data penyetoran sampah secara digital.
    </p>

    <div class="grid md:grid-cols-2 gap-6 mt-8">

        <div class="bg-green-100 p-6 rounded-xl">
            <h2 class="font-bold text-xl text-green-700 mb-3">
                Visi
            </h2>
            <p>
                Mewujudkan lingkungan yang bersih dan sehat melalui pengelolaan sampah modern.
            </p>
        </div>

        <div class="bg-green-100 p-6 rounded-xl">
            <h2 class="font-bold text-xl text-green-700 mb-3">
                Misi
            </h2>
            <ul class="list-disc ml-5 space-y-2">
                <li>Mengurangi sampah lingkungan</li>
                <li>Meningkatkan kesadaran masyarakat</li>
                <li>Mempermudah pendataan bank sampah</li>
            </ul>
        </div>

    </div>

</div>

@endsection