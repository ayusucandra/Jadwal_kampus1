<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Jadwal Kuliah - UHN Denpasar</title>
    @vite(['resources/css/app.css'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-full bg-gradient-to-br from-blue-900 to-indigo-900 flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-10 max-w-xl w-full text-center">
        
        <!-- Logo -->
        <img 
            src="{{ asset('images/logo-uhn.jpeg') }}" 
            alt="Logo UHN Denpasar"
            class="w-32 md:w-36 mx-auto mb-6 rounded-full shadow-lg border-4 border-yellow-400"
        >

        <!-- Judul -->
        <h1 class="text-3xl md:text-4xl font-black text-blue-900 mb-4">
            Portal Jadwal Kuliah
        </h1>

        <!-- Subjudul -->
        <p class="text-base md:text-lg text-gray-700 mb-8 leading-relaxed">
            Program Studi Informatika<br>
            Universitas Hindu Negeri Denpasar
        </p>

        <!-- Tombol Login -->
        <a 
            href="{{ route('login') }}"
            class="inline-flex items-center justify-center bg-green-600 hover:bg-green-700
                   text-white px-10 py-4 rounded-full text-lg font-bold
                   shadow-lg transition hover:scale-105"
        >
            Masuk ke Sistem →
        </a>

        <!-- Footer kecil -->
        <p class="text-sm text-gray-500 mt-6">
            Admin • Dosen • Mahasiswa
        </p>
    </div>
</body>
</html>