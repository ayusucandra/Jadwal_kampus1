@extends('layouts.dashboard')

@section('title', 'Nilai Dosen')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-200 to-blue-400 p-4 md:p-8">
        <h1 class="text-2xl md:text-3xl font-black text-blue-900 text-center mb-6 md:mb-10">
            PENILAIAN & NILAI MAHASISWA
        </h1>

        <!-- Tombol Input Nilai Baru -->
        <div class="flex justify-end mb-6 md:mb-10">
            <button class="bg-green-600 hover:bg-green-700 text-white px-6 md:px-8 py-3 md:py-4 rounded-2xl text-sm md:text-base font-bold shadow-lg transition hover:scale-[1.02]">
                + Input Nilai Baru
            </button>
        </div>

        <!-- Grid Kartu Nilai -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
            <!-- 1. Technopreneurship -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 p-4 md:p-5">
                    <h3 class="text-lg md:text-xl font-black text-black">Technopreneurship</h3>
                    <p class="text-sm md:text-base text-black/90 mt-1">IF23A - Kelas Denpasar</p>
                </div>
                <div class="p-4 md:p-5">
                    <div class="space-y-4">
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Rata-rata Kelas</span>
                            <span class="font-black text-xl md:text-2xl text-yellow-600">85.5</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Tertinggi</span>
                            <span class="font-black text-green-600 text-base md:text-lg">95</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Terendah</span>
                            <span class="font-black text-red-600 text-base md:text-lg">60</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Sudah Dinilai</span>
                            <span class="font-black text-blue-600 text-base md:text-lg">30 / 30</span>
                        </div>
                    </div>

                    <div class="mt-5 flex gap-3">
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Lihat Detail
                        </button>
                        <button class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-black py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Edit Nilai
                        </button>
                    </div>
                </div>
            </div>

            <!-- 2. Kewarganegaraan -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-pink-500 to-pink-600 p-4 md:p-5">
                    <h3 class="text-lg md:text-xl font-black text-black">Kewarganegaraan</h3>
                    <p class="text-sm md:text-base text-black/90 mt-1">IF23A - Kelas Denpasar</p>
                </div>
                <div class="p-4 md:p-5">
                    <div class="space-y-4">
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Rata-rata Kelas</span>
                            <span class="font-black text-xl md:text-2xl text-pink-600">88.0</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Tertinggi</span>
                            <span class="font-black text-green-600 text-base md:text-lg">98</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Terendah</span>
                            <span class="font-black text-red-600 text-base md:text-lg">70</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Sudah Dinilai</span>
                            <span class="font-black text-blue-600 text-base md:text-lg">30 / 30</span>
                        </div>
                    </div>

                    <div class="mt-5 flex gap-3">
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Lihat Detail
                        </button>
                        <button class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-black py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Edit Nilai
                        </button>
                    </div>
                </div>
            </div>

            <!-- 3. Proyek Perangkat Lunak -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 p-4 md:p-5">
                    <h3 class="text-lg md:text-xl font-black text-black">Proyek Perangkat Lunak</h3>
                    <p class="text-sm md:text-base text-black/90 mt-1">IF23A - Lab Komputer Denpasar</p>
                </div>
                <div class="p-4 md:p-5">
                    <div class="space-y-4">
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Rata-rata Kelas</span>
                            <span class="font-black text-xl md:text-2xl text-green-600">82.3</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Tertinggi</span>
                            <span class="font-black text-green-600 text-base md:text-lg">92</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Terendah</span>
                            <span class="font-black text-red-600 text-base md:text-lg">55</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Sudah Dinilai</span>
                            <span class="font-black text-orange-600 text-base md:text-lg">25 / 30</span>
                        </div>
                    </div>

                    <div class="mt-5 flex gap-3">
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Lihat Detail
                        </button>
                        <button class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-black py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Edit Nilai
                        </button>
                    </div>
                </div>
            </div>

            <!-- 4. Teknologi Blockchain -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-4 md:p-5">
                    <h3 class="text-lg md:text-xl font-black text-black">Teknologi Blockchain</h3>
                    <p class="text-sm md:text-base text-black/90 mt-1">IF23A - Lab Komputer Denpasar</p>
                </div>
                <div class="p-4 md:p-5">
                    <div class="space-y-4">
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Rata-rata Kelas</span>
                            <span class="font-black text-xl md:text-2xl text-blue-600">80.0</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Tertinggi</span>
                            <span class="font-black text-green-600 text-base md:text-lg">90</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Terendah</span>
                            <span class="font-black text-red-600 text-base md:text-lg">65</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Sudah Dinilai</span>
                            <span class="font-black text-blue-600 text-base md:text-lg">30 / 30</span>
                        </div>
                    </div>

                    <div class="mt-5 flex gap-3">
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Lihat Detail
                        </button>
                        <button class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-black py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Edit Nilai
                        </button>
                    </div>
                </div>
            </div>

            <!-- 5. Pengembangan Web -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-4 md:p-5">
                    <h3 class="text-lg md:text-xl font-black text-black">Pengembangan Web</h3>
                    <p class="text-sm md:text-base text-black/90 mt-1">IF23A - Lab Komputer Denpasar</p>
                </div>
                <div class="p-4 md:p-5">
                    <div class="space-y-4">
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Rata-rata Kelas</span>
                            <span class="font-black text-xl md:text-2xl text-purple-600">87.2</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Tertinggi</span>
                            <span class="font-black text-green-600 text-base md:text-lg">96</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Terendah</span>
                            <span class="font-black text-red-600 text-base md:text-lg">68</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Sudah Dinilai</span>
                            <span class="font-black text-blue-600 text-base md:text-lg">30 / 30</span>
                        </div>
                    </div>

                    <div class="mt-5 flex gap-3">
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Lihat Detail
                        </button>
                        <button class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-black py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Edit Nilai
                        </button>
                    </div>
                </div>
            </div>

            <!-- 6. Pembelajaran Mesin -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 p-4 md:p-5">
                    <h3 class="text-lg md:text-xl font-black text-black">Pembelajaran Mesin</h3>
                    <p class="text-sm md:text-base text-black/90 mt-1">IF23A - Kelas Denpasar</p>
                </div>
                <div class="p-4 md:p-5">
                    <div class="space-y-4">
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Rata-rata Kelas</span>
                            <span class="font-black text-xl md:text-2xl text-indigo-600">83.7</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Tertinggi</span>
                            <span class="font-black text-green-600 text-base md:text-lg">94</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Terendah</span>
                            <span class="font-black text-red-600 text-base md:text-lg">62</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Sudah Dinilai</span>
                            <span class="font-black text-blue-600 text-base md:text-lg">30 / 30</span>
                        </div>
                    </div>

                    <div class="mt-5 flex gap-3">
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Lihat Detail
                        </button>
                        <button class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-black py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Edit Nilai
                        </button>
                    </div>
                </div>
            </div>

            <!-- 7. Analisis Jejaring Sosial -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-red-600 p-4 md:p-5">
                    <h3 class="text-lg md:text-xl font-black text-black">Analisis Jejaring Sosial</h3>
                    <p class="text-sm md:text-base text-black/90 mt-1">IF23A - Kelas Denpasar</p>
                </div>
                <div class="p-4 md:p-5">
                    <div class="space-y-4">
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Rata-rata Kelas</span>
                            <span class="font-black text-xl md:text-2xl text-red-600">84.1</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Tertinggi</span>
                            <span class="font-black text-green-600 text-base md:text-lg">93</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Nilai Terendah</span>
                            <span class="font-black text-red-600 text-base md:text-lg">64</span>
                        </div>
                        <div class="flex justify-between text-sm md:text-base">
                            <span class="text-gray-600 font-medium">Sudah Dinilai</span>
                            <span class="font-black text-blue-600 text-base md:text-lg">30 / 30</span>
                        </div>
                    </div>

                    <div class="mt-5 flex gap-3">
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Lihat Detail
                        </button>
                        <button class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-black py-3 rounded-xl text-sm md:text-base font-bold transition">
                            Edit Nilai
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Kembali -->
        <div class="text-center mt-10 md:mt-12">
            <a href="{{ route('dosen.dashboard') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-8 md:px-10 py-3 md:py-4 rounded-full text-base md:text-lg font-black shadow-xl transition hover:scale-[1.02]">
                ← Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection