<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIRS - STMI Jakarta</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-indigo-700 p-4 shadow-md text-white">
        <div class="container mx-auto flex justify-between">
            <a href="/" class="font-bold text-lg">HOSPITAL SYSTEM</a>
            <div class="space-x-4">
                <a href="{{ route('patients.index') }}" class="hover:text-indigo-200">Pasien</a>
                <a href="{{ route('medical-records.index') }}" class="hover:text-indigo-200">Rekam Medis</a>
            </div>
        </div>
    </nav>
    <div class="container mx-auto mt-10 p-4">
        @yield('content')
    </div>
</body>
</html>