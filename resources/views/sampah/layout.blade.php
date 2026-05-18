<!DOCTYPE html>
<html>
<head>
    <title>Bank Sampah</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-green-50">

<nav class="bg-green-600 p-4 text-white shadow-lg">
    <div class="container mx-auto">
        <h1 class="text-2xl font-bold">
            Bank Sampah Digital
        </h1>
    </div>
</nav>

<div class="container mx-auto mt-8">
    @yield('content')
</div>

</body>
</html>