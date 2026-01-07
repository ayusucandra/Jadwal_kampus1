@extends('layouts.dashboard')

@section('title', 'Tambah Dosen Baru')

@section('content')
    <main class="flex-1 p-6 md:p-10 bg-gradient-to-br from-gray-50 to-blue-50">
        <h1 class="text-3xl md:text-4xl font-extrabold text-blue-900 mb-8 md:mb-12 text-center">
            TAMBAH DOSEN BARU
        </h1>

        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl p-6 md:p-10">
            <form method="POST" action="{{ route('admin.tambah-dosen.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">
                            Nama Lengkap
                        </label>
                        <input type="text" name="nama" required
                               class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                      focus:outline-none focus:ring-4 focus:ring-blue-300">
                    </div>

                    <!-- Gelar -->
                    <div>
                        <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">
                            Gelar
                        </label>
                        <input type="text" name="gelar" placeholder="S.Kom., M.Kom"
                               class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                      focus:outline-none focus:ring-4 focus:ring-blue-300">
                    </div>

                    <!-- Tempat Lahir -->
                    <div>
                        <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">
                            Tempat Lahir
                        </label>
                        <input type="text" name="tempat_lahir"
                               class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                      focus:outline-none focus:ring-4 focus:ring-blue-300">
                    </div>

                    <!-- Tanggal Lahir -->
                    <div>
                        <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">
                            Tanggal Lahir
                        </label>
                        <input type="date" name="tanggal_lahir"
                               class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                      focus:outline-none focus:ring-4 focus:ring-blue-300">
                    </div>

                    <!-- NIP -->
                    <div>
                        <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">
                            NIP
                        </label>
                        <input type="text" name="nip"
                               class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                      focus:outline-none focus:ring-4 focus:ring-blue-300">
                    </div>

                    <!-- Agama -->
                    <div>
                        <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">
                            Agama
                        </label>
                        <select name="agama"
                                class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                       focus:outline-none focus:ring-4 focus:ring-blue-300">
                            <option value="">-- Pilih Agama --</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">
                            Email
                        </label>
                        <input type="email" name="email" required
                               class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                      focus:outline-none focus:ring-4 focus:ring-blue-300">
                    </div>

                    <!-- Handphone -->
                    <div>
                        <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">
                            Handphone/WA
                        </label>
                        <input type="text" name="handphone"
                               class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                      focus:outline-none focus:ring-4 focus:ring-blue-300">
                    </div>

                    <!-- Foto Profil -->
                    <div class="md:col-span-2">
                        <label class="block text-base md:text-lg font-bold text-blue-900 mb-2 md:mb-3">
                            Foto Profil
                        </label>

                        <input type="file" name="foto" accept="image/*"
                               class="w-full px-4 md:px-5 py-3 md:py-4 text-sm md:text-base border-2 border-blue-200 rounded-xl
                                      file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                                      file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                        <p class="text-xs md:text-sm text-gray-600 mt-2">
                            Kosongkan jika ingin pakai foto default
                        </p>
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <div class="text-center mt-8 md:mt-12">
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-10 md:px-14 py-3 md:py-4 rounded-xl
                                   text-base md:text-lg font-extrabold shadow-lg hover:shadow-xl transition hover:scale-[1.02]">
                        SIMPAN DOSEN
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection