@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-purple-50 to-pink-100">
        <div class="p-4 md:p-6 lg:p-8 max-w-7xl mx-auto">
            <!-- Greeting -->
            <h1 class="text-2xl md:text-3xl font-black text-purple-800 mb-2">
                Halo, {{ Auth::user()->name ?? 'Mahasiswa' }} Test 4! 👋
            </h1>
            <p class="text-sm md:text-base text-purple-700 mb-8">
                Portal Jadwal Kuliah - Kelas IF23A, Universitas Hindu Negeri I Gusti Bagus Sugriwa Denpasar
            </p>

            <!-- Jadwal Hari Ini -->
            <h2 class="text-xl md:text-2xl font-black text-purple-800 mb-4">
                📅 Jadwal Hari Ini ({{ now()->format('l, d F Y') }})
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 mb-10">
                <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-2xl p-5 md:p-6 shadow-xl">
                    <h3 class="text-lg md:text-xl font-black mb-2">Kewarganegaraan</h3>
                    <p class="text-sm md:text-base opacity-90 mb-3">10.00 - 11.40 | Kelas Denpasar</p>
                    <p class="text-sm md:text-base">Dosen: Ni Wayan Ayu Mamadi, S.Ag., M.Pd.H</p>
                </div>

                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-2xl p-5 md:p-6 shadow-xl">
                    <h3 class="text-lg md:text-xl font-black mb-2">Proyek Perangkat Lunak</h3>
                    <p class="text-sm md:text-base opacity-90 mb-3">13.00 - 15.30 | Lab Komputer Denpasar</p>
                    <p class="text-sm md:text-base">Dosen: NI KETUT GITA SARASWATI, S.E., S.Kom., M.Kom</p>
                </div>
            </div>

            <!-- Semua Jadwal Kuliah -->
            <h2 class="text-xl md:text-2xl font-black text-purple-800 mb-5">📚 Semua Jadwal Kuliah</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                <!-- Kartu Jadwal -->
                <div class="bg-white rounded-2xl shadow-xl p-5 hover:shadow-2xl transition hover:-translate-y-1">
                    <h3 class="text-lg font-black text-purple-800 mb-2">Technopreneurship</h3>
                    <p class="text-sm text-purple-700 font-bold mb-2">Senin 14.00 - 16.00</p>
                    <p class="text-sm text-gray-700">Ruang: Kelas Denpasar</p>
                    <p class="text-sm text-gray-700">Dosen: NI MADE RAI KRISTINA, SE., MM</p>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-5 hover:shadow-2xl transition hover:-translate-y-1">
                    <h3 class="text-lg font-black text-purple-800 mb-2">Kewarganegaraan</h3>
                    <p class="text-sm text-purple-700 font-bold mb-2">Selasa 10.00 - 11.40</p>
                    <p class="text-sm text-gray-700">Ruang: Kelas Denpasar</p>
                    <p class="text-sm text-gray-700">Dosen: Ni Wayan Ayu Mamadi, S.Ag., M.Pd.H</p>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-5 hover:shadow-2xl transition hover:-translate-y-1">
                    <h3 class="text-lg font-black text-purple-800 mb-2">Proyek Perangkat Lunak</h3>
                    <p class="text-sm text-purple-700 font-bold mb-2">Selasa 13.00 - 15.30</p>
                    <p class="text-sm text-gray-700">Ruang: Lab Komputer Denpasar</p>
                    <p class="text-sm text-gray-700">Dosen: NI KETUT GITA SARASWATI, S.E., S.Kom., M.Kom</p>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-5 hover:shadow-2xl transition hover:-translate-y-1">
                    <h3 class="text-lg font-black text-purple-800 mb-2">Teknologi Blockchain</h3>
                    <p class="text-sm text-purple-700 font-bold mb-2">Rabu 13.00 - 15.30</p>
                    <p class="text-sm text-gray-700">Ruang: Lab Komputer Denpasar</p>
                    <p class="text-sm text-gray-700">Dosen: I GEDE AGUS KRISNA WARMAYANA, S.Kom., M.T</p>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-5 hover:shadow-2xl transition hover:-translate-y-1">
                    <h3 class="text-lg font-black text-purple-800 mb-2">Pengembangan Web</h3>
                    <p class="text-sm text-purple-700 font-bold mb-2">Kamis 07.30 - 10.00</p>
                    <p class="text-sm text-gray-700">Ruang: Lab Komputer Denpasar</p>
                    <p class="text-sm text-gray-700">Dosen: I GEDE WAHYU SANJAYA, ST., M.Kom</p>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-5 hover:shadow-2xl transition hover:-translate-y-1">
                    <h3 class="text-lg font-black text-purple-800 mb-2">Pembelajaran Mesin</h3>
                    <p class="text-sm text-purple-700 font-bold mb-2">Kamis 13.00 - 15.30</p>
                    <p class="text-sm text-gray-700">Ruang: Kelas Denpasar</p>
                    <p class="text-sm text-gray-700">Dosen: I MADE ANOM MAHARTHA DINATA, M.Kom.</p>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-5 hover:shadow-2xl transition hover:-translate-y-1">
                    <h3 class="text-lg font-black text-purple-800 mb-2">Analisis Jejaring Sosial</h3>
                    <p class="text-sm text-purple-700 font-bold mb-2">Jumat 07.30 - 10.00</p>
                    <p class="text-sm text-gray-700">Ruang: Kelas Denpasar</p>
                    <p class="text-sm text-gray-700">Dosen: I PUTU ADI SASKARA, S.Kom., M.I.Kom</p>
                </div>
            </div>
        </div>
    </div>
@endsection