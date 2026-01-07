@extends('layouts.dashboard')

@section('title', 'Jadwal Mengajar')

@section('content')
    <div class="p-4 md:p-6">
        <h1 class="text-2xl md:text-3xl font-black text-white text-center mb-6 md:mb-8 tracking-tight">
            JADWAL MENGAJAR SEMESTER INI
        </h1>

        <div class="bg-white/95 rounded-2xl shadow-xl p-4 md:p-6 overflow-x-auto">
            <table class="min-w-[1100px] w-full table-fixed">
                <thead>
                    <tr class="bg-blue-50">
                        <th class="w-20 text-sm md:text-base font-bold py-3 px-3 text-right text-blue-900">Jam</th>
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                            <th class="text-sm md:text-base font-black text-blue-900 py-3 px-3 text-center">
                                {{ $hari }}
                            </th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @php $processed = [] @endphp

                    @for ($hour = 7; $hour <= 18; $hour++)
                        <tr>
                            <td class="text-sm md:text-base font-bold text-right pr-3 py-3 bg-blue-50 text-blue-800 border-t border-blue-100">
                                {{ sprintf('%02d', $hour) }}.00
                            </td>

                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                @php
                                    $key = $hari . '-' . $hour;
                                    if (in_array($key, $processed)) {
                                        continue;
                                    }

                                    $jadwal = $jadwals->where('hari', $hari)
                                                      ->filter(function ($j) use ($hour) {
                                                          return \Carbon\Carbon::parse($j->jam_mulai)->hour == $hour;
                                                      })
                                                      ->first();

                                    $rowspan = 1;
                                    $bgColor = 'gray-200';

                                    if ($jadwal) {
                                        $start = \Carbon\Carbon::parse($jadwal->jam_mulai);
                                        $end = \Carbon\Carbon::parse($jadwal->jam_selesai);
                                        $rowspan = $end->diffInHours($start);
                                        if ($end->minute > 0) $rowspan += 1;

                                        $colors = ['yellow', 'pink', 'green', 'blue', 'purple', 'indigo', 'red'];
                                        $colorIndex = $jadwal->id % 7;
                                        $bgColor = $colors[$colorIndex] . '-400';

                                        for ($i = 1; $i < $rowspan; $i++) {
                                            $processed[] = $hari . '-' . ($hour + $i);
                                        }
                                    }
                                @endphp

                                <td class="p-2 border-t border-gray-100 align-top"
                                    @if($jadwal && $rowspan > 1) rowspan="{{ $rowspan }}" @endif>
                                    @if($jadwal)
                                        <div class="h-full bg-{{ $bgColor }} rounded-xl p-3 md:p-4 flex flex-col gap-1 text-white shadow-md">
                                            <p class="text-sm md:text-base font-black leading-snug text-center">
                                                {{ $jadwal->mata_kuliah }}
                                            </p>

                                            <div class="text-xs md:text-sm opacity-95">
                                                <p class="text-center">Dosen: <span class="font-semibold">{{ $jadwal->dosen }}</span></p>
                                                <p class="text-center">Ruangan: <span class="font-semibold">{{ $jadwal->ruangan }}</span></p>
                                                <p class="text-center">Kelas: <span class="font-semibold">{{ $jadwal->kelas }}</span></p>
                                                <p class="text-center mt-1 font-semibold">
                                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H.i') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H.i') }}
                                                </p>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('dosen.dashboard') }}"
               class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl text-sm md:text-base font-bold shadow-md transition hover:scale-[1.02]">
                ← Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection