@extends('layouts.dashboard')

@section('title', 'Tambah Jadwal Baru')

@section('content')
<main class="flex-1 p-6 md:p-10 bg-gradient-to-br from-gray-50 to-blue-50">
    <h1 class="text-3xl md:text-4xl font-extrabold text-blue-900 mb-8 md:mb-12 text-center">
        TAMBAH JADWAL BARU
    </h1>

    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-xl p-6 md:p-10">
        <form method="POST" action="{{ route('admin.tambah-jadwal.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                <!-- Semester -->
                <div>
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">Semester</label>
                    <select name="semester" required
                            class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                   focus:outline-none focus:ring-4 focus:ring-blue-300">
                        <option value="Ganjil 2025/2026">Ganjil 2025/2026</option>
                        <option value="Genap 2025/2026">Genap 2025/2026</option>
                    </select>
                </div>

                <!-- SKS -->
                <div>
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">SKS</label>
                    <input type="number" name="sks" value="3" min="1" max="6" required
                           class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                  focus:outline-none focus:ring-4 focus:ring-blue-300">
                </div>

                <!-- Mata Kuliah -->
                <div class="md:col-span-2">
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">Mata Kuliah</label>
                    <div class="flex items-center gap-3">
                        <select name="mata_kuliah" id="matkul-select" required
                                class="flex-1 px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                       focus:outline-none focus:ring-4 focus:ring-blue-300 transition">
                            <option value="">-- Pilih atau Ketik Mata Kuliah --</option>
                        </select>

                        <button type="button" onclick="toggleNewInput('matkul')"
                                class="bg-green-600 hover:bg-green-700 text-white w-11 h-11 md:w-12 md:h-12 rounded-xl
                                       text-xl md:text-2xl font-bold shadow transition hover:scale-105 flex items-center justify-center flex-shrink-0">
                            +
                        </button>
                    </div>

                    <input type="text" id="new-matkul"
                           placeholder="Ketik nama baru lalu tekan Enter..."
                           class="hidden mt-3 w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-green-200 rounded-xl
                                  focus:outline-none focus:ring-4 focus:ring-green-300 transition">
                </div>

                <!-- Dosen -->
                <div class="md:col-span-2">
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">Dosen</label>
                    <div class="flex items-center gap-3">
                        <select name="dosen" id="dosen-select" required
                                class="flex-1 px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                       focus:outline-none focus:ring-4 focus:ring-blue-300 transition">
                            <option value="">-- Pilih atau Ketik Nama Dosen --</option>
                        </select>

                        <button type="button" onclick="toggleNewInput('dosen')"
                                class="bg-green-600 hover:bg-green-700 text-white w-11 h-11 md:w-12 md:h-12 rounded-xl
                                       text-xl md:text-2xl font-bold shadow transition hover:scale-105 flex items-center justify-center flex-shrink-0">
                            +
                        </button>
                    </div>

                    <input type="text" id="new-dosen"
                           placeholder="Ketik nama baru lalu tekan Enter..."
                           class="hidden mt-3 w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-green-200 rounded-xl
                                  focus:outline-none focus:ring-4 focus:ring-green-300 transition">
                </div>

                <!-- Kelas -->
                <div>
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">Kelas</label>
                    <select name="kelas" required
                            class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                   focus:outline-none focus:ring-4 focus:ring-blue-300 transition">
                        <option value="">-- Pilih Kelas --</option>
                        <option>IF23A</option>
                    </select>
                </div>

                <!-- Hari -->
                <div>
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">Hari</label>
                    <select name="hari" required
                            class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                   focus:outline-none focus:ring-4 focus:ring-blue-300 transition">
                        <option value="">-- Pilih Hari --</option>
                        <option>Senin</option>
                        <option>Selasa</option>
                        <option>Rabu</option>
                        <option>Kamis</option>
                        <option>Jumat</option>
                    </select>
                </div>

                <!-- Jam Mulai -->
                <div>
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">Jam Mulai</label>
                    <input type="time" name="jam_mulai" required
                           class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                  focus:outline-none focus:ring-4 focus:ring-blue-300 transition">
                </div>

                <!-- Jam Selesai -->
                <div>
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">Jam Selesai</label>
                    <input type="time" name="jam_selesai" required
                           class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                  focus:outline-none focus:ring-4 focus:ring-blue-300 transition">
                </div>

                <!-- Ruangan -->
                <div class="md:col-span-2">
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">Ruangan</label>
                    <select name="ruangan" required
                            class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                   focus:outline-none focus:ring-4 focus:ring-blue-300 transition">
                        <option value="">-- Pilih Ruangan --</option>
                        <option>Kelas Denpasar</option>
                        <option>Lab Komputer Denpasar</option>
                    </select>
                </div>

                <!-- Tipe Kelas -->
                <div>
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">Tipe Kelas</label>
                    <select name="tipe_kelas" required
                            class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                   focus:outline-none focus:ring-4 focus:ring-blue-300">
                        <option value="offline">Offline (Tatap Muka)</option>
                        <option value="online">Online</option>
                        <option value="hybrid">Hybrid (Campur)</option>
                    </select>
                </div>

                <!-- Link Online -->
                <div class="md:col-span-2">
                    <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">
                        Link Online (Zoom/Meet)
                    </label>
                    <input type="url" name="link_online" placeholder="https://zoom.us/j/..."
                           class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                  focus:outline-none focus:ring-4 focus:ring-blue-300">
                </div>
            </div>

            <!-- Tombol Simpan Jadwal -->
            <div class="flex justify-center mt-8 md:mt-12">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-10 md:px-14 py-3 md:py-4 rounded-xl
                               text-sm md:text-base font-bold shadow-lg hover:shadow-xl transition">
                    Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</main>

<script>
    function toggleNewInput(type) {
        const input = document.getElementById('new-' + type);
        input.classList.toggle('hidden');
        if (!input.classList.contains('hidden')) {
            input.value = '';
            input.focus();
        }
    }

    function editSelected(type) {
        const select = document.getElementById(type + '-select');
        const selectedValue = select.value;
        if (selectedValue && selectedValue !== '') {
            const input = document.getElementById('new-' + type);
            input.value = selectedValue;
            input.classList.remove('hidden');
            input.focus();
            input.select();
        }
    }

    document.getElementById('new-matkul').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const value = this.value.trim();
            if (value) {
                const select = document.getElementById('matkul-select');
                let found = false;
                for (let option of select.options) {
                    if (option.value === value) {
                        option.selected = true;
                        found = true;
                        break;
                    }
                }
                if (!found) {
                    const newOption = document.createElement('option');
                    newOption.value = value;
                    newOption.textContent = value;
                    newOption.selected = true;
                    select.appendChild(newOption);
                }
                this.value = '';
                this.classList.add('hidden');
            }
        }
    });

    document.getElementById('new-dosen').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const value = this.value.trim();
            if (value) {
                const select = document.getElementById('dosen-select');
                let found = false;
                for (let option of select.options) {
                    if (option.value === value) {
                        option.selected = true;
                        found = true;
                        break;
                    }
                }
                if (!found) {
                    const newOption = document.createElement('option');
                    newOption.value = value;
                    newOption.textContent = value;
                    newOption.selected = true;
                    select.appendChild(newOption);
                }
                this.value = '';
                this.classList.add('hidden');
            }
        }
    });
</script>
@endsection