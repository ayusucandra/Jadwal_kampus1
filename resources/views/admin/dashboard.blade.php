@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
    <main class="flex-1 p-6 md:p-8 lg:p-10 bg-gradient-to-br from-gray-50 to-blue-50">
        <h1 class="text-3xl md:text-4xl font-black text-blue-900 mb-2 text-center">
            DASHBOARD ADMIN
        </h1>
        <p class="text-base md:text-lg text-blue-800 mb-8 text-center">
            Sistem Jadwal Kuliah Informatika Denpasar
        </p>

        <!-- Statistik Card -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6 mb-10">
            <!-- Total Jadwal -->
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-3">📅</div>
                <h3 class="text-3xl font-black text-blue-800">{{ $totalJadwal }}</h3>
                <p class="text-sm font-semibold text-gray-600 mt-2">Total Jadwal</p>
            </div>

            <!-- Total Kelas -->
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-3">👥</div>
                <h3 class="text-3xl font-black text-green-800">{{ $kelasCount }}</h3>
                <p class="text-sm font-semibold text-gray-600 mt-2">Total Kelas</p>
            </div>

            <!-- Total Mata Kuliah -->
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-3">📚</div>
                <h3 class="text-3xl font-black text-indigo-800">{{ $mataKuliahsCount }}</h3>
                <p class="text-sm font-semibold text-gray-600 mt-2">Total Mata Kuliah</p>
            </div>

            <!-- Total Dosen -->
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-3">👨‍🏫</div>
                <h3 class="text-3xl font-black text-purple-800">{{ $dosensCount }}</h3>
                <p class="text-sm font-semibold text-gray-600 mt-2">Total Dosen</p>
            </div>

            <!-- Total SKS -->
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-3">📊</div>
                <h3 class="text-3xl font-black text-teal-800">{{ $totalSks }}</h3>
                <p class="text-sm font-semibold text-gray-600 mt-2">Total SKS</p>
            </div>

            <!-- Jadwal Hari Ini -->
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-3">🔔</div>
                <h3 class="text-3xl font-black text-orange-800">{{ $jadwalHariIni }}</h3>
                <p class="text-sm font-semibold text-gray-600 mt-2">Jadwal Hari Ini</p>
            </div>

            <!-- Total Ruangan -->
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-3">🏢</div>
                <h3 class="text-3xl font-black text-red-800">{{ $ruanganCount }}</h3>
                <p class="text-sm font-semibold text-gray-600 mt-2">Total Ruangan</p>
            </div>
        </div>

        <!-- Akses Cepat -->
        <h2 class="text-2xl md:text-3xl font-black text-blue-900 mb-6 text-center">
            Akses Cepat
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6 max-w-7xl mx-auto">
            <!-- Kelola Jadwal Kuliah -->
            <a href="{{ route('admin.kelola-jadwal') }}"
               class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl shadow-lg hover:shadow-xl transition p-6 text-center">
                <div class="text-4xl mb-3 text-white">📅</div>
                <h3 class="text-lg font-black text-white mb-1">Kelola Jadwal Kuliah</h3>
                <p class="text-sm text-blue-100">Lihat, edit, atau hapus jadwal</p>
            </a>

            <!-- Tambah Jadwal Baru -->
            <a href="{{ route('admin.tambah-jadwal') }}"
               class="bg-gradient-to-br from-green-600 to-green-800 rounded-2xl shadow-lg hover:shadow-xl transition p-6 text-center">
                <div class="text-4xl mb-3 text-white">➕</div>
                <h3 class="text-lg font-black text-white mb-1">Tambah Jadwal Baru</h3>
                <p class="text-sm text-green-100">Buat jadwal perkuliahan baru</p>
            </a>

            <!-- Penjadwalan Otomatis -->
            <a href="{{ route('admin.scheduling') }}"
               class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-2xl shadow-lg hover:shadow-xl transition p-6 text-center">
                <div class="text-4xl mb-3 text-white">⚙️</div>
                <h3 class="text-lg font-black text-white mb-1">Penjadwalan Otomatis</h3>
                <p class="text-sm text-indigo-100">Generate jadwal tanpa bentrok</p>
            </a>

            <!-- Profil Dosen -->
            <a href="{{ route('admin.profile-dosen') }}"
               class="bg-gradient-to-br from-purple-600 to-purple-800 rounded-2xl shadow-lg hover:shadow-xl transition p-6 text-center">
                <div class="text-4xl mb-3 text-white">👨‍🏫</div>
                <h3 class="text-lg font-black text-white mb-1">Profil Dosen</h3>
                <p class="text-sm text-purple-100">Lihat profil lengkap dosen</p>
            </a>
        </div>
    </main>
@endsection