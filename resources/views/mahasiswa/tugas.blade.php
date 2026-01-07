@extends('layouts.dashboard')

@section('title', 'Tugas Mahasiswa')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 to-pink-100 p-4 md:p-6 lg:p-8">
    <div class="max-w-6xl mx-auto">

        <!-- Judul -->
        <h1 class="text-2xl md:text-3xl lg:text-4xl font-black text-purple-800 mb-8 md:mb-10 text-center">
            📝 Tugas Saya
        </h1>

        <!-- Grid Tugas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-green-600
                        hover:shadow-2xl transition hover:-translate-y-1 h-full flex flex-col">
                <h3 class="text-lg md:text-xl font-black text-purple-800 mb-2">
                    Technopreneurship
                </h3>
                <p class="text-sm md:text-base text-gray-700 mb-4">
                    Business Model Canvas
                </p>
                <p class="text-base md:text-lg font-bold text-green-600 mt-auto">
                    Sudah Upload ✓
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-red-600
                        hover:shadow-2xl transition hover:-translate-y-1 h-full flex flex-col">
                <h3 class="text-lg md:text-xl font-black text-purple-800 mb-2">
                    Kewarganegaraan
                </h3>
                <p class="text-sm md:text-base text-gray-700 mb-4">
                    Esai Pancasila Era Digital
                </p>
                <p class="text-base md:text-lg font-bold text-red-600 mt-auto">
                    Belum Upload !
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-green-600
                        hover:shadow-2xl transition hover:-translate-y-1 h-full flex flex-col">
                <h3 class="text-lg md:text-xl font-black text-purple-800 mb-2">
                    Proyek Perangkat Lunak
                </h3>
                <p class="text-sm md:text-base text-gray-700 mb-4">
                    Prototype Aplikasi
                </p>
                <p class="text-base md:text-lg font-bold text-green-600 mt-auto">
                    Sudah Upload ✓
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-green-600
                        hover:shadow-2xl transition hover:-translate-y-1 h-full flex flex-col">
                <h3 class="text-lg md:text-xl font-black text-purple-800 mb-2">
                    Teknologi Blockchain
                </h3>
                <p class="text-sm md:text-base text-gray-700 mb-4">
                    Analisis Kasus
                </p>
                <p class="text-base md:text-lg font-bold text-green-600 mt-auto">
                    Sudah Upload ✓
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-yellow-600
                        hover:shadow-2xl transition hover:-translate-y-1 h-full flex flex-col">
                <h3 class="text-lg md:text-xl font-black text-purple-800 mb-2">
                    Pengembangan Web
                </h3>
                <p class="text-sm md:text-base text-gray-700 mb-4">
                    Website Portofolio
                </p>
                <p class="text-base md:text-lg font-bold text-yellow-600 mt-auto">
                    Menunggu Review
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-green-600
                        hover:shadow-2xl transition hover:-translate-y-1 h-full flex flex-col">
                <h3 class="text-lg md:text-xl font-black text-purple-800 mb-2">
                    Pembelajaran Mesin
                </h3>
                <p class="text-sm md:text-base text-gray-700 mb-4">
                    Model Klasifikasi
                </p>
                <p class="text-base md:text-lg font-bold text-green-600 mt-auto">
                    Sudah Upload ✓
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-red-600
                        hover:shadow-2xl transition hover:-translate-y-1 h-full flex flex-col">
                <h3 class="text-lg md:text-xl font-black text-purple-800 mb-2">
                    Analisis Jejaring Sosial
                </h3>
                <p class="text-sm md:text-base text-gray-700 mb-4">
                    Laporan Centrality
                </p>
                <p class="text-base md:text-lg font-bold text-red-600 mt-auto">
                    Belum Upload !
                </p>
            </div>

        </div>

        <!-- Tombol Kembali -->
        <div class="text-center mt-10 md:mt-12">
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="inline-block bg-purple-600 hover:bg-purple-700 text-white
                      px-8 md:px-10 py-3 md:py-4 rounded-full
                      text-base md:text-lg font-bold shadow-lg transition hover:scale-105">
                ← Kembali ke Dashboard
            </a>
        </div>

    </div>
</div>
@endsection