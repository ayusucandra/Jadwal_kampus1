<aside class="fixed inset-y-0 left-0 w-64 md:w-72 bg-gradient-to-b from-blue-900 to-blue-800 text-white flex flex-col shadow-2xl z-50 overflow-y-auto">
    <!-- Logo & Header -->
    <div class="p-5 md:p-6 text-center border-b border-blue-700/70">
        <img src="{{ asset('images/logo-uhn.jpeg') }}" alt="Logo UHNG"
             class="w-20 md:w-24 mx-auto rounded-full shadow-xl border-4 border-white/90">
        <h2 class="mt-4 text-lg md:text-xl font-extrabold tracking-wide">Panel Admin</h2>
        <p class="text-blue-200 text-sm md:text-base mt-1">UHN Denpasar</p>
    </div>

    <!-- Menu Navigasi -->
    <nav class="flex-1 px-3 md:px-4 py-5 space-y-2">
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 py-3 px-4 rounded-xl text-sm md:text-base font-semibold transition
           {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-500 text-black shadow' : 'hover:bg-blue-700/60' }}">
            <span class="text-xl md:text-2xl">🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.kelola-jadwal') }}"
           class="flex items-center gap-3 py-3 px-4 rounded-xl text-sm md:text-base font-semibold transition
           {{ request()->routeIs('admin.kelola-jadwal') ? 'bg-yellow-500 text-black shadow' : 'hover:bg-blue-700/60' }}">
            <span class="text-xl md:text-2xl">📅</span>
            <span>Kelola Jadwal</span>
        </a>

        <a href="{{ route('admin.tambah-jadwal') }}"
           class="flex items-center gap-3 py-3 px-4 rounded-xl text-sm md:text-base font-semibold transition
           {{ request()->routeIs('admin.tambah-jadwal') ? 'bg-yellow-500 text-black shadow' : 'hover:bg-blue-700/60' }}">
            <span class="text-xl md:text-2xl">➕</span>
            <span>Tambah Jadwal</span>
        </a>

        <a href="{{ route('admin.scheduling') }}"
           class="flex items-center gap-3 py-3 px-4 rounded-xl text-sm md:text-base font-semibold transition
           {{ request()->routeIs('admin.scheduling') ? 'bg-yellow-500 text-black shadow' : 'hover:bg-blue-700/60' }}">
            <span class="text-xl md:text-2xl">⚙️</span>
            <span>Penjadwalan Otomatis</span>
        </a>

        <a href="{{ route('admin.tambah-dosen.create') }}"
           class="flex items-center gap-3 py-3 px-4 rounded-xl text-sm md:text-base font-semibold transition hover:bg-blue-700/60">
            <span class="text-xl md:text-2xl">👨‍🏫</span>
            <span>Tambah Dosen</span>
        </a>

        <a href="{{ route('admin.profile-dosen') }}"
           class="flex items-center gap-3 py-3 px-4 rounded-xl text-sm md:text-base font-semibold transition
           {{ request()->routeIs('admin.profile-dosen') ? 'bg-yellow-500 text-black shadow' : 'hover:bg-blue-700/60' }}">
            <span class="text-xl md:text-2xl">📋</span>
            <span>Profil Dosen</span>
        </a>
    </nav>

    <!-- User Info & Logout -->
    <div class="px-4 md:px-5 pb-6 pt-5 border-t border-blue-700/70">
        <div class="text-center mb-4">
            <p class="text-sm md:text-base font-bold truncate">{{ auth()->user()->name }}</p>
            <p class="text-blue-200 text-xs md:text-sm mt-1">Administrator</p>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit"
                class="w-full flex items-center justify-center gap-2 py-3 px-4 bg-red-600 hover:bg-red-700 rounded-xl text-sm md:text-base font-bold transition shadow">
                <span class="text-xl md:text-2xl">🚪</span>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>