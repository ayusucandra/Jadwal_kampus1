@extends('layouts.dashboard')

@section('title', 'Kelola Jadwal')

@section('content')
<main class="flex-1 p-6 md:p-10 bg-gradient-to-br from-gray-50 to-blue-50">
    <h1 class="text-3xl md:text-4xl font-extrabold text-blue-900 mb-8 md:mb-12 text-center">
        KELOLA JADWAL
    </h1>

    <!-- Header: Tombol Tambah Jadwal & Back to Dashboard -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-8">
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.tambah-jadwal') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl text-sm md:text-base font-bold shadow transition">
                + Tambah Jadwal
            </a>
            <a href="{{ route('admin.dashboard') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-xl text-sm md:text-base font-bold shadow transition">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Pilihan Per Halaman & Pagination -->
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-end">
            <div class="flex flex-wrap items-center gap-2">
                <label class="text-sm md:text-base font-bold text-blue-900">Tampilkan:</label>
                <form method="GET" action="{{ route('admin.kelola-jadwal') }}" class="flex items-center gap-2">
                    @foreach(['search', 'semester'] as $param)
                        <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                    @endforeach
                    <select name="per_page" onchange="this.form.submit()"
                            class="px-4 py-2 text-sm md:text-base border border-blue-200 rounded-xl bg-white text-black font-semibold">
                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                    </select>
                    <span class="text-sm md:text-base font-semibold text-blue-900">per halaman</span>
                </form>
            </div>

            <div class="text-sm md:text-base">
                {{ $jadwals->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <!-- Search & Filter Semester -->
    <div class="mb-8 flex flex-col items-center gap-4">
        <!-- Search -->
        <form method="GET" action="{{ route('admin.kelola-jadwal') }}" class="w-full max-w-3xl">
            @foreach(['semester', 'per_page'] as $param)
                <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
            @endforeach
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari mata kuliah, dosen, kelas, ruangan..."
                       class="flex-1 px-4 py-3 rounded-xl border border-blue-200 text-black text-sm md:text-base
                              focus:outline-none focus:ring-4 focus:ring-blue-200">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl text-sm md:text-base font-bold shadow transition">
                    🔍 Cari
                </button>
            </div>
        </form>

        <!-- Filter Semester -->
        <div class="flex flex-col sm:flex-row items-center gap-3">
            <label class="text-sm md:text-base font-bold text-black">Filter Semester:</label>
            <form method="GET" action="{{ route('admin.kelola-jadwal') }}" class="flex items-center gap-3">
                @foreach(['search', 'per_page'] as $param)
                    <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                @endforeach
                <select name="semester" onchange="this.form.submit()"
                        class="px-4 py-3 text-sm md:text-base border border-blue-200 rounded-xl bg-white text-black font-semibold">
                    <option value="">Semua Semester</option>
                    <option value="Ganjil 2025/2026" {{ request('semester') == 'Ganjil 2025/2026' ? 'selected' : '' }}>
                        Ganjil 2025/2026
                    </option>
                    <option value="Genap 2025/2026" {{ request('semester') == 'Genap 2025/2026' ? 'selected' : '' }}>
                        Genap 2025/2026
                    </option>
                </select>
            </form>

            @if(request('search') || request('semester'))
                <a href="{{ route('admin.kelola-jadwal') }}"
                   class="sm:ml-2 bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl text-sm md:text-base font-bold shadow transition">
                    Reset Filter
                </a>
            @endif
        </div>
    </div>

    <!-- Tabel Jadwal -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm md:text-base">
                <thead class="bg-gradient-to-r from-blue-800 to-blue-900 text-white">
                    <tr>
                        <th class="py-3 px-4 text-center font-bold">No</th>
                        <th class="py-3 px-4 text-center font-bold">Mata Kuliah</th>
                        <th class="py-3 px-4 text-center font-bold">Dosen</th>
                        <th class="py-3 px-4 text-center font-bold">SKS</th>
                        <th class="py-3 px-4 text-center font-bold">Kelas</th>
                        <th class="py-3 px-4 text-center font-bold">Semester</th>
                        <th class="py-3 px-4 text-center font-bold">Hari & Jam</th>
                        <th class="py-3 px-4 text-center font-bold">Ruangan</th>
                        <th class="py-3 px-4 text-center font-bold">Tipe Kelas</th>
                        <th class="py-3 px-4 text-center font-bold">Link Online</th>
                        <th class="py-3 px-4 text-center font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $jadwal)
                        <tr class="border-b border-gray-200 hover:bg-blue-50 transition">
                            <td class="py-3 px-4 text-center">
                                {{ $jadwals->firstItem() + $loop->index }}
                            </td>
                            <td class="py-3 px-4 text-center font-semibold text-blue-900">
                                {{ $jadwal->mata_kuliah }}
                            </td>
                            <td class="py-3 px-4 text-center">{{ $jadwal->dosen }}</td>
                            <td class="py-3 px-4 text-center">{{ $jadwal->sks }}</td>
                            <td class="py-3 px-4 text-center">{{ $jadwal->kelas }}</td>
                            <td class="py-3 px-4 text-center">{{ $jadwal->semester }}</td>
                            <td class="py-3 px-4 text-center">
                                <div class="font-semibold">{{ $jadwal->hari }}</div>
                                <div class="text-gray-600">
                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center">{{ $jadwal->ruangan }}</td>
                            <td class="py-3 px-4 text-center capitalize">{{ $jadwal->tipe_kelas ?? 'offline' }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($jadwal->link_online)
                                    <a href="{{ $jadwal->link_online }}" target="_blank"
                                       class="text-blue-600 underline hover:text-blue-800 font-semibold">
                                        Buka Link
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex flex-wrap items-center justify-center gap-2">
                                    <button onclick="showDetail({{ $jadwal->toJson() }})"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow">
                                        Detail
                                    </button>
                                    <button onclick="showEdit({{ $jadwal->toJson() }})"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded-lg text-sm font-bold shadow">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.jadwal.destroy', $jadwal) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-16 text-center text-base md:text-lg font-semibold text-gray-500">
                                Tidak ada data jadwal ditemukan
                                @if(request('search') || request('semester'))
                                    <br>
                                    <a href="{{ route('admin.kelola-jadwal') }}"
                                       class="text-blue-600 underline mt-3 inline-block text-sm md:text-base font-semibold">
                                        Bersihkan Filter
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Detail Jadwal -->
    <div id="detailModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8 max-w-3xl w-full">
            <h2 class="text-xl md:text-2xl font-bold text-blue-900 mb-6 text-center">DETAIL JADWAL</h2>
            <div class="space-y-3 text-sm md:text-base text-black" id="detailContent"></div>
            <div class="text-center mt-6">
                <button onclick="closeModal('detailModal')"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl text-sm font-bold shadow">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Edit Jadwal -->
    <div id="editModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8 max-w-4xl w-full">
            <h2 class="text-xl md:text-2xl font-bold text-blue-900 mb-6 text-center">EDIT JADWAL</h2>
            <form id="editForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-black" id="editContent"></div>
                <div class="text-center mt-6 flex justify-center gap-4">
                    <button type="button" onclick="closeModal('editModal')"
                            class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl text-sm font-bold shadow">
                        Batal
                    </button>
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl text-sm font-bold shadow">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showDetail(jadwal) {
            const content = document.getElementById('detailContent');
            content.innerHTML = `
                <p><strong class="font-bold">Mata Kuliah:</strong> ${jadwal.mata_kuliah}</p>
                <p><strong class="font-bold">Dosen:</strong> ${jadwal.dosen}</p>
                <p><strong class="font-bold">SKS:</strong> ${jadwal.sks}</p>
                <p><strong class="font-bold">Kelas:</strong> ${jadwal.kelas}</p>
                <p><strong class="font-bold">Semester:</strong> ${jadwal.semester}</p>
                <p><strong class="font-bold">Hari:</strong> ${jadwal.hari}</p>
                <p><strong class="font-bold">Jam:</strong> ${jadwal.jam_mulai.substring(0,5)} - ${jadwal.jam_selesai.substring(0,5)}</p>
                <p><strong class="font-bold">Ruangan:</strong> ${jadwal.ruangan}</p>
                <p><strong class="font-bold">Tipe Kelas:</strong> ${jadwal.tipe_kelas || 'Offline'}</p>
                <p><strong class="font-bold">Link Online:</strong> ${
                    jadwal.link_online
                        ? '<a href="' + jadwal.link_online + '" target="_blank" class="text-blue-600 underline font-semibold">Buka Link</a>'
                        : '-'
                }</p>
            `;
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function showEdit(jadwal) {
            const content = document.getElementById('editContent');
            document.getElementById('editForm').action = '/admin/jadwal/' + jadwal.id;

            content.innerHTML = `
                <div>
                    <label class="block text-sm font-bold mb-1">Mata Kuliah</label>
                    <input type="text" name="mata_kuliah" value="${jadwal.mata_kuliah}" required
                           class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Dosen</label>
                    <input type="text" name="dosen" value="${jadwal.dosen}" required
                           class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">SKS</label>
                    <input type="number" name="sks" value="${jadwal.sks}" required
                           class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Kelas</label>
                    <input type="text" name="kelas" value="${jadwal.kelas}" required
                           class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Hari</label>
                    <input type="text" name="hari" value="${jadwal.hari}" required
                           class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Jam Mulai</label>
                    <input type="time" name="jam_mulai" value="${jadwal.jam_mulai.substring(0,5)}" required
                           class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Jam Selesai</label>
                    <input type="time" name="jam_selesai" value="${jadwal.jam_selesai.substring(0,5)}" required
                           class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Ruangan</label>
                    <input type="text" name="ruangan" value="${jadwal.ruangan}" required
                           class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold mb-1">Link Online</label>
                    <input type="url" name="link_online" value="${jadwal.link_online || ''}"
                           class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
            `;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }
    </script>
</main>
@endsection