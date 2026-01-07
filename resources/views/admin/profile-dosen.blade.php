@extends('layouts.dashboard')

@section('title', 'Profil Dosen')

@section('content')
<main class="flex-1 p-6 md:p-10 bg-gradient-to-br from-gray-50 to-blue-50">
    <h1 class="text-3xl md:text-4xl font-extrabold text-blue-900 mb-8 md:mb-12 text-center">
        PROFIL DOSEN
    </h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($dosens as $dosen)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
                <!-- Foto Dosen -->
                <div class="h-56 bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center">
                    @if($dosen->foto && file_exists(public_path('images/' . $dosen->foto)))
                        <img src="{{ asset('images/' . $dosen->foto) }}"
                             alt="Foto {{ $dosen->nama }}"
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-lg font-bold text-gray-500">No Foto</span>
                    @endif
                </div>

                <!-- Info Dosen -->
                <div class="p-5 text-center">
                    <h3 class="text-lg md:text-xl font-bold text-blue-900">
                        {{ $dosen->nama }}
                    </h3>
                    <p class="text-sm font-semibold text-gray-700 mt-1">
                        {{ $dosen->gelar ?? '-' }}
                    </p>
                    <p class="text-sm text-gray-600 mt-3">{{ $dosen->email }}</p>
                    <p class="text-sm text-gray-600 mb-4">{{ $dosen->handphone ?? '-' }}</p>

                    <div class="flex justify-center gap-3">
                        <button onclick="showEdit({{ $dosen->toJson() }})"
                            class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded-lg text-sm font-bold shadow">
                            Edit
                        </button>
                        <button onclick="showDelete({{ $dosen->id }}, '{{ addslashes($dosen->nama) }}')"
                            class="bg-red-600 hover:bg-red-700 text-black px-4 py-2 rounded-lg text-sm font-bold shadow">
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20">
                <p class="text-xl font-semibold text-gray-500">
                    Belum ada data dosen
                </p>
            </div>
        @endforelse
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8 max-w-3xl w-full">
            <h2 class="text-xl md:text-2xl font-bold text-blue-900 mb-6 text-center">
                EDIT PROFIL DOSEN
            </h2>

            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-black" id="editContent"></div>

                <div class="text-center mt-6 flex justify-center gap-4">
                    <button type="button" onclick="closeModal('editModal')"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl text-sm font-bold">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl text-sm font-bold">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div id="deleteModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-xl p-6 max-w-md w-full text-center">
            <h2 class="text-xl font-bold text-red-600 mb-4">Hapus Dosen?</h2>
            <p class="text-sm text-black mb-6">
                Yakin hapus dosen <span id="deleteName" class="font-bold"></span>?
            </p>

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')

                <div class="flex justify-center gap-4">
                    <button type="button" onclick="closeModal('deleteModal')"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl text-sm font-bold">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl text-sm font-bold">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showEdit(dosen) {
            document.getElementById('editForm').action = '/admin/dosen/' + dosen.id;

            document.getElementById('editContent').innerHTML = `
                <div>
                    <label class="block text-sm font-bold mb-1">Nama</label>
                    <input type="text" name="nama" value="${dosen.nama}" required
                        class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Gelar</label>
                    <input type="text" name="gelar" value="${dosen.gelar || ''}"
                        class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Email</label>
                    <input type="email" name="email" value="${dosen.email}" required
                        class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Handphone</label>
                    <input type="text" name="handphone" value="${dosen.handphone || ''}"
                        class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold mb-2">Ganti Foto</label>
                    <input type="file" name="foto" accept="image/*"
                        class="w-full px-4 py-2 text-sm border rounded-lg">
                </div>
            `;

            document.getElementById('editModal').classList.remove('hidden');
        }

        function showDelete(id, nama) {
            document.getElementById('deleteName').textContent = nama;
            document.getElementById('deleteForm').action = '/admin/dosen/' + id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
    </script>
</main>
@endsection