<aside class="w-64 min-h-screen bg-gradient-to-b from-purple-800 to-purple-900 text-white flex flex-col shadow-xl">
    <!-- Header -->
    <div class="px-6 py-6 text-center border-b border-purple-700/60">
        <img src="{{ asset('images/logo-uhn.jpeg') }}"
             alt="Logo UHN"
             class="w-24 h-24 mx-auto rounded-full shadow-lg border-4 border-white object-cover">

        <h2 class="mt-4 text-base font-bold tracking-wide">Panel Mahasiswa</h2>
        <p class="text-purple-200 text-xs mt-1">UHN Denpasar</p>
    </div>

    <!-- Menu -->
    <nav class="flex-1 px-4 py-5 space-y-2">
        <a href="{{ route('mahasiswa.dashboard') }}"
           class="flex items-center gap-3 py-2.5 px-4 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('mahasiswa.dashboard')
                ? 'bg-purple-600 ring-2 ring-yellow-300'
                : 'hover:bg-purple-700/70' }}">
            <span class="text-lg">🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('mahasiswa.jadwal') }}"
           class="flex items-center gap-3 py-2.5 px-4 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('mahasiswa.jadwal')
                ? 'bg-purple-600 ring-2 ring-yellow-300'
                : 'hover:bg-purple-700/70' }}">
            <span class="text-lg">📅</span>
            <span>Jadwal Kuliah</span>
        </a>

        <a href="{{ route('mahasiswa.tugas') }}"
           class="flex items-center gap-3 py-2.5 px-4 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('mahasiswa.tugas')
                ? 'bg-purple-600 ring-2 ring-yellow-300'
                : 'hover:bg-purple-700/70' }}">
            <span class="text-lg">📝</span>
            <span>Tugas</span>
        </a>

        <a href="{{ route('mahasiswa.nilai') }}"
           class="flex items-center gap-3 py-2.5 px-4 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('mahasiswa.nilai')
                ? 'bg-purple-600 ring-2 ring-yellow-300'
                : 'hover:bg-purple-700/70' }}">
            <span class="text-lg">⭐</span>
            <span>Nilai</span>
        </a>
    </nav>

    <!-- Footer -->
    <div class="px-4 py-5 border-t border-purple-700/60">
        <div class="text-center mb-4">
            <p class="text-sm font-semibold leading-tight">
                {{ Auth::user()->name ?? 'Mahasiswa' }}
            </p>
            <p class="text-purple-200 text-xs mt-1">
                NIM: {{ Auth::user()->email }}
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 py-2.5 px-4 bg-red-600 hover:bg-red-700 rounded-xl text-sm font-semibold transition">
                <span class="text-lg">🚪</span>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>