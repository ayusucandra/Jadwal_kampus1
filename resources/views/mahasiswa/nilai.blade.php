@extends('layouts.dashboard')

@section('title', 'Nilai Mahasiswa')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-purple-50 to-pink-100 p-4 md:p-6 lg:p-8">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-2xl md:text-3xl lg:text-4xl font-black text-purple-800 mb-8 md:mb-10 text-center">
                ⭐ Nilai Saya
            </h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                <!-- Technopreneurship -->
                <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-green-600 hover:shadow-2xl transition transform hover:-translate-y-1">
                    <h3 class="text-lg md:text-xl font-black text-purple-800 mb-3">Technopreneurship</h3>
                    <p class="text-3xl md:text-4xl font-black text-green-600 text-center mt-6">A <span class="text-base md:text-lg font-bold">(95)</span></p>
                </div>

                <!-- Kewarganegaraan -->
                <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-green-600 hover:shadow-2xl transition transform hover:-translate-y-1">
                    <h3 class="text-lg md:text-xl font-black text-purple-800 mb-3">Kewarganegaraan</h3>
                    <p class="text-3xl md:text-4xl font-black text-green-600 text-center mt-6">A- <span class="text-base md:text-lg font-bold">(88)</span></p>
                </div>

                <!-- Proyek Perangkat Lunak -->
                <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-yellow-600 hover:shadow-2xl transition transform hover:-translate-y-1">
                    <h3 class="text-lg md:text-xl font-black text-purple-800 mb-3">Proyek Perangkat Lunak</h3>
                    <p class="text-3xl md:text-4xl font-black text-yellow-600 text-center mt-6">B+ <span class="text-base md:text-lg font-bold">(82)</span></p>
                </div>

                <!-- Teknologi Blockchain -->
                <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-green-600 hover:shadow-2xl transition transform hover:-translate-y-1">
                    <h3 class="text-lg md:text-xl font-black text-purple-800 mb-3">Teknologi Blockchain</h3>
                    <p class="text-3xl md:text-4xl font-black text-green-600 text-center mt-6">A <span class="text-base md:text-lg font-bold">(90)</span></p>
                </div>

                <!-- Pengembangan Web -->
                <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-green-600 hover:shadow-2xl transition transform hover:-translate-y-1">
                    <h3 class="text-lg md:text-xl font-black text-purple-800 mb-3">Pengembangan Web</h3>
                    <p class="text-3xl md:text-4xl font-black text-green-600 text-center mt-6">A- <span class="text-base md:text-lg font-bold">(87)</span></p>
                </div>

                <!-- Pembelajaran Mesin -->
                <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-yellow-600 hover:shadow-2xl transition transform hover:-translate-y-1">
                    <h3 class="text-lg md:text-xl font-black text-purple-800 mb-3">Pembelajaran Mesin</h3>
                    <p class="text-3xl md:text-4xl font-black text-yellow-600 text-center mt-6">B <span class="text-base md:text-lg font-bold">(80)</span></p>
                </div>

                <!-- Analisis Jejaring Sosial -->
                <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border-l-4 border-green-600 hover:shadow-2xl transition transform hover:-translate-y-1">
                    <h3 class="text-lg md:text-xl font-black text-purple-800 mb-3">Analisis Jejaring Sosial</h3>
                    <p class="text-3xl md:text-4xl font-black text-green-600 text-center mt-6">A- <span class="text-base md:text-lg font-bold">(89)</span></p>
                </div>
            </div>

            <div class="text-center mt-10 md:mt-12">
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-8 md:px-10 py-3 md:py-4 rounded-full text-base md:text-lg font-bold shadow-lg transition hover:scale-105">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
@endsection