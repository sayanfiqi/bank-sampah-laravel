<!DOCTYPE html>
<html>
<head>
    <title>Bank Sampah Digital</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-green-50 min-h-screen">

<nav class="bg-green-700 shadow-lg">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">

        <div>
            <h1 class="text-2xl font-bold text-white">
                🌱 Bank Sampah Digital
            </h1>
        </div>

        <div class="space-x-4">
            <a href="/" class="text-white hover:text-green-200 font-medium">
                Home
            </a>

            <a href="/sampah" class="text-white hover:text-green-200 font-medium">
                Data Sampah
            </a>

            <a href="/profil" class="text-white hover:text-green-200 font-medium">
                Profil
            </a>

            <a href="/kontak" class="text-white hover:text-green-200 font-medium">
                Kontak
            </a>
        </div>
    </div>
</nav>

<div class="container mx-auto px-6 py-8">
    @yield('content')
</div>

</body>
</html>