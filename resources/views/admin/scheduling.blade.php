@extends('layouts.dashboard')

@section('title', 'Penjadwalan Otomatis')

@section('content')
<main class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
    {{-- Wrapper biar konten ketengah + nggak kepotong --}}
    <div class="max-w-6xl mx-auto px-6 py-8">

        {{-- Header --}}
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between mb-8">
            <h1 class="text-3xl md:text-4xl font-extrabold text-blue-900 leading-tight">
                PENJADWALAN OTOMATIS
            </h1>

            <div class="w-full md:w-80">
                <label class="block text-sm font-semibold text-blue-900 mb-2 md:text-right">
                    Pilih Semester
                </label>
                <select name="semester"
                    class="w-full px-4 py-3 text-sm border border-blue-200 rounded-xl bg-white
                           focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="Ganjil 2025/2026">Ganjil 2025/2026</option>
                    <option value="Genap 2025/2026">Genap 2025/2026</option>
                </select>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
            {{-- Mata Kuliah --}}
            <div class="bg-white rounded-2xl shadow p-5 text-center hover:shadow-lg transition">
                <div class="text-4xl mb-3">📚</div>
                <h3 class="text-lg font-bold text-blue-900">Mata Kuliah</h3>
                <p class="text-sm text-gray-600 mt-1">{{ $mataKuliahsCount }} Terdaftar</p>
            </div>

            {{-- Dosen --}}
            <div class="bg-white rounded-2xl shadow p-5 text-center hover:shadow-lg transition">
                <div class="text-4xl mb-3">👨‍🏫</div>
                <h3 class="text-lg font-bold text-blue-900">Dosen</h3>
                <p class="text-sm text-gray-600 mt-1">{{ $dosensCount }} Terdaftar</p>
            </div>

            {{-- Ruangan --}}
            <div class="bg-white rounded-2xl shadow p-5 text-center hover:shadow-lg transition">
                <div class="text-4xl mb-3">🏛️</div>
                <h3 class="text-lg font-bold text-blue-900">Ruangan</h3>
                <p class="text-sm text-gray-600 mt-1">{{ $ruanganCount }} Terdaftar</p>
            </div>

            {{-- Kelas --}}
            <div class="bg-white rounded-2xl shadow p-5 text-center hover:shadow-lg transition">
                <div class="text-4xl mb-3">👥</div>
                <h3 class="text-lg font-bold text-blue-900">Kelas</h3>
                <p class="text-sm text-gray-600 mt-1">{{ $kelasCount }} Terdaftar</p>
            </div>
        </div>

        {{-- Tombol Generate --}}
        <div class="flex justify-center mb-10">
            <form action="{{ route('admin.scheduling.generate') }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-bold
                           px-8 py-3 rounded-xl shadow transition">
                    GENERATE JADWAL OTOMATIS
                </button>
            </form>
        </div>

        {{-- Preview --}}
        @if(session('jadwal_otomatis'))
            <div class="bg-white rounded-2xl shadow overflow-hidden mb-8">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-lg font-bold text-blue-900 text-center">
                        PREVIEW JADWAL OTOMATIS
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-blue-900 text-white">
                            <tr>
                                <th class="py-3 px-4 text-center font-semibold">No</th>
                                <th class="py-3 px-4 text-center font-semibold">Mata Kuliah</th>
                                <th class="py-3 px-4 text-center font-semibold">Dosen</th>
                                <th class="py-3 px-4 text-center font-semibold">Kelas</th>
                                <th class="py-3 px-4 text-center font-semibold">Hari & Jam</th>
                                <th class="py-3 px-4 text-center font-semibold">Ruangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(session('jadwal_otomatis') as $index => $jadwal)
                                <tr class="border-b hover:bg-blue-50 transition">
                                    <td class="py-3 px-4 text-center">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4 text-center font-semibold text-blue-900">
                                        {{ $jadwal['mata_kuliah'] }}
                                    </td>
                                    <td class="py-3 px-4 text-center">{{ $jadwal['dosen'] }}</td>
                                    <td class="py-3 px-4 text-center">{{ $jadwal['kelas'] }}</td>
                                    <td class="py-3 px-4 text-center">
                                        {{ $jadwal['hari'] }}<br>
                                        {{ $jadwal['jam_mulai'] }} - {{ $jadwal['jam_selesai'] }}
                                    </td>
                                    <td class="py-3 px-4 text-center">{{ $jadwal['ruangan'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tombol Simpan & Generate ulang --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-between">
                <form action="{{ route('admin.scheduling.store') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold
                               px-6 py-3 rounded-xl shadow transition">
                        SIMPAN JADWAL OTOMATIS INI
                    </button>
                </form>

                <a href="{{ route('admin.scheduling') }}"
                   class="w-full sm:w-auto text-center bg-gray-600 hover:bg-gray-700 text-white font-bold
                          px-6 py-3 rounded-xl shadow transition">
                    GENERATE ULANG
                </a>
            </div>
        @endif

    </div>
</main>
@endsection