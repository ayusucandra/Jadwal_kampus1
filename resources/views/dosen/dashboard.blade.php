@extends('layouts.dashboard')

@section('title', 'Dashboard Dosen')

@section('content')
    <!-- Kalender -->
    <div class="bg-black/50 rounded-2xl p-6 mb-8 shadow-xl">
        <h2 class="text-2xl md:text-3xl font-bold mb-6 text-center text-yellow-400">Kalender</h2>

        <div class="grid grid-cols-7 gap-2 md:gap-3 text-center">
            <div class="text-sm md:text-base font-bold text-yellow-400">Su</div>
            <div class="text-sm md:text-base font-bold text-yellow-400">Mo</div>
            <div class="text-sm md:text-base font-bold text-yellow-400">Tu</div>
            <div class="text-sm md:text-base font-bold text-yellow-400">We</div>
            <div class="text-sm md:text-base font-bold text-yellow-400">Th</div>
            <div class="text-sm md:text-base font-bold text-yellow-400">Fr</div>
            <div class="text-sm md:text-base font-bold text-yellow-400">Sa</div>

            @php
                $today = now()->day;
                $daysInMonth = now()->daysInMonth;
                $startDay = now()->startOfMonth()->dayOfWeekIso; // 1 = Senin, 7 = Minggu
                $offset = $startDay == 7 ? 0 : $startDay;
            @endphp

            @for ($i = 1; $i < $offset; $i++)
                <div></div>
            @endfor

            @for ($day = 1; $day <= $daysInMonth; $day++)
                <div class="py-3 md:py-4 text-base md:text-lg font-bold rounded-xl transition
                    {{ $day == $today ? 'bg-yellow-500 text-black shadow-lg' : 'hover:bg-white/10' }}">
                    {{ $day }}
                </div>
            @endfor
        </div>
    </div>

    <!-- Jadwal Minggu Ini -->
    <div class="bg-black/50 rounded-2xl p-6 mb-8 shadow-xl">
        <h2 class="text-2xl md:text-3xl font-bold mb-6 text-center text-yellow-400">Jadwal Minggu Ini</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm md:text-base">
                <thead class="border-b-2 border-yellow-500">
                    <tr>
                        <th class="py-3 px-4 font-bold">Hari</th>
                        <th class="py-3 px-4 font-bold">Jam</th>
                        <th class="py-3 px-4 font-bold">Mata Kuliah</th>
                        <th class="py-3 px-4 font-bold">Ruangan</th>
                        <th class="py-3 px-4 font-bold">Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-white/10 hover:bg-white/5">
                        <td class="py-3 px-4">Senin</td>
                        <td class="py-3 px-4">14.00 - 16.00</td>
                        <td class="py-3 px-4 font-semibold">Technopreneurship</td>
                        <td class="py-3 px-4">Kelas Denpasar</td>
                        <td class="py-3 px-4">IF23A</td>
                    </tr>
                    <tr class="border-b border-white/10 hover:bg-white/5">
                        <td class="py-3 px-4">Selasa</td>
                        <td class="py-3 px-4">10.00 - 11.40</td>
                        <td class="py-3 px-4 font-semibold">Kewarganegaraan</td>
                        <td class="py-3 px-4">Kelas Denpasar</td>
                        <td class="py-3 px-4">IF23A</td>
                    </tr>
                    <tr class="border-b border-white/10 hover:bg-white/5">
                        <td class="py-3 px-4">Selasa</td>
                        <td class="py-3 px-4">13.00 - 15.30</td>
                        <td class="py-3 px-4 font-semibold">Proyek Perangkat Lunak</td>
                        <td class="py-3 px-4">Lab Komputer Denpasar</td>
                        <td class="py-3 px-4">IF23A</td>
                    </tr>
                    <tr class="border-b border-white/10 hover:bg-white/5">
                        <td class="py-3 px-4">Rabu</td>
                        <td class="py-3 px-4">13.00 - 15.30</td>
                        <td class="py-3 px-4 font-semibold">Teknologi Blockchain</td>
                        <td class="py-3 px-4">Lab Komputer Denpasar</td>
                        <td class="py-3 px-4">IF23A</td>
                    </tr>
                    <tr class="border-b border-white/10 hover:bg-white/5">
                        <td class="py-3 px-4">Kamis</td>
                        <td class="py-3 px-4">07.30 - 10.00</td>
                        <td class="py-3 px-4 font-semibold">Pengembangan Web</td>
                        <td class="py-3 px-4">Lab Komputer Denpasar</td>
                        <td class="py-3 px-4">IF23A</td>
                    </tr>
                    <tr class="border-b border-white/10 hover:bg-white/5">
                        <td class="py-3 px-4">Kamis</td>
                        <td class="py-3 px-4">13.00 - 15.30</td>
                        <td class="py-3 px-4 font-semibold">Pembelajaran Mesin</td>
                        <td class="py-3 px-4">Kelas Denpasar</td>
                        <td class="py-3 px-4">IF23A</td>
                    </tr>
                    <tr class="hover:bg-white/5">
                        <td class="py-3 px-4">Jumat</td>
                        <td class="py-3 px-4">07.30 - 10.00</td>
                        <td class="py-3 px-4 font-semibold">Analisis Jejaring Sosial</td>
                        <td class="py-3 px-4">Kelas Denpasar</td>
                        <td class="py-3 px-4">IF23A</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Status Tugas & Statistik Nilai -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Status Tugas -->
        <div class="bg-black/50 rounded-2xl p-6 shadow-xl">
            <h2 class="text-xl md:text-2xl font-bold text-yellow-400 mb-6 text-center">Status Tugas</h2>

            <ul class="space-y-4 text-sm md:text-base">
                <li class="flex items-start">
                    <div class="w-8 h-8 bg-green-600 rounded-full mr-3 flex items-center justify-center flex-shrink-0">
                        <span class="text-black font-bold">✓</span>
                    </div>
                    <span>Technopreneurship - <span class="text-green-300 font-semibold">Sudah Upload (30/30)</span></span>
                </li>
                <li class="flex items-start">
                    <div class="w-8 h-8 bg-red-600 rounded-full mr-3 flex items-center justify-center flex-shrink-0">
                        <span class="text-black font-bold">!</span>
                    </div>
                    <span>Kewarganegaraan - <span class="text-red-300 font-semibold">Belum Upload (5/30)</span></span>
                </li>
                <li class="flex items-start">
                    <div class="w-8 h-8 bg-green-600 rounded-full mr-3 flex items-center justify-center flex-shrink-0">
                        <span class="text-black font-bold">✓</span>
                    </div>
                    <span>Proyek Perangkat Lunak - <span class="text-green-300 font-semibold">Sudah Upload (28/30)</span></span>
                </li>
            </ul>
        </div>

        <!-- Statistik Nilai -->
        <div class="bg-black/50 rounded-2xl p-6 shadow-xl">
            <h2 class="text-xl md:text-2xl font-bold text-yellow-400 mb-6 text-center">Statistik Nilai</h2>

            <div class="space-y-4 text-sm md:text-base">
                <div class="flex justify-between">
                    <span class="text-gray-300">Nilai Tertinggi</span>
                    <span class="font-bold text-green-300">95</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-300">Nilai Rata-rata</span>
                    <span class="font-bold text-yellow-300">85</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-300">Nilai Terendah</span>
                    <span class="font-bold text-red-300">60</span>
                </div>
            </div>
        </div>
    </div>
@endsection