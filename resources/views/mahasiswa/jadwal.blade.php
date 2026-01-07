@extends('layouts.dashboard')

@section('title', 'Jadwal Kuliah Mahasiswa')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-purple-50 to-pink-100 p-4 md:p-6 lg:p-8">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-2xl md:text-3xl lg:text-4xl font-black text-purple-900 text-center mb-6 md:mb-8 tracking-tight">
                JADWAL KULIAH SEMESTER INI
            </h1>

            <div class="bg-white rounded-2xl shadow-xl p-4 md:p-6 overflow-x-auto">
                <table class="min-w-full table-fixed text-xs md:text-sm">
                    <thead>
                        <tr class="bg-purple-100">
                            <th class="w-20 md:w-24 text-xs md:text-sm font-bold py-3 md:py-4">Jam</th>
                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                <th class="text-xs md:text-sm font-black text-purple-900 py-3 md:py-4">
                                    {{ $hari }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @php $processed = [] @endphp
                        @for ($hour = 7; $hour <= 18; $hour++)
                            <tr>
                                <td class="text-xs md:text-sm font-bold text-right pr-3 md:pr-4 py-4 md:py-5 bg-purple-50 text-purple-800 border-t border-purple-200">
                                    {{ sprintf('%02d', $hour) }}.00
                                </td>

                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                    @php
                                        $key = $hari . '-' . $hour;
                                        if (in_array($key, $processed)) {
                                            continue;
                                        }

                                        $jadwal = $jadwals->where('hari', $hari)
                                                          ->filter(fn($j) => \Carbon\Carbon::parse($j->jam_mulai)->hour == $hour)
                                                          ->first();

                                        $rowspan = 1;
                                        $bgColor = 'gray-200';

                                        if ($jadwal) {
                                            $start = \Carbon\Carbon::parse($jadwal->jam_mulai);
                                            $end = \Carbon\Carbon::parse($jadwal->jam_selesai);

                                            $rowspan = max(1, $end->diffInHours($start));
                                            if ($end->minute > 0) $rowspan += 1;

                                            $colors = ['pink', 'purple', 'indigo', 'green', 'yellow', 'red', 'blue'];
                                            $colorIndex = $jadwal->id % 7;
                                            $bgColor = $colors[$colorIndex] . '-400';

                                            for ($i = 1; $i < $rowspan; $i++) {
                                                $processed[] = $hari . '-' . ($hour + $i);
                                            }
                                        }
                                    @endphp

                                    <td class="p-1 md:p-2 border-t border-gray-200 align-top"
                                        @if($jadwal && $rowspan > 1) rowspan="{{ $rowspan }}" @endif>
                                        @if($jadwal)
                                            <div class="h-full bg-{{ $bgColor }} rounded-xl p-3 md:p-4 flex flex-col justify-center items-center text-white shadow-md">
                                                <p class="text-sm md:text-base font-black text-center leading-snug">
                                                    {{ $jadwal->mata_kuliah }}
                                                </p>

                                                <p class="text-[11px] md:text-xs mt-2 text-center">
                                                    Dosen: {{ $jadwal->dosen }}
                                                </p>
                                                <p class="text-[11px] md:text-xs text-center">
                                                    Ruangan: {{ $jadwal->ruangan }}
                                                </p>
                                                <p class="text-[11px] md:text-xs text-center">
                                                    Kelas: {{ $jadwal->kelas }}
                                                </p>

                                                <p class="text-[11px] md:text-xs mt-2 font-semibold">
                                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H.i') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H.i') }}
                                                </p>
                                            </div>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <div class="text-center mt-8 md:mt-10">
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-8 md:px-10 py-3 md:py-4 rounded-full text-base md:text-lg font-bold shadow-lg transition hover:scale-105">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
@endsection