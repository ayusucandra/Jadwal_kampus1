<aside class="fixed inset-y-0 left-0 w-64 h-screen overflow-y-auto bg-gradient-to-b from-green-800 to-green-900 text-white flex flex-col shadow-xl z-50">
    <!-- Header -->
    <div class="p-6 text-center border-b border-green-700">
        <img src="{{ asset('images/logo-uhn.jpeg') }}"
             alt="Logo UHN"
             class="w-24 mx-auto rounded-full shadow-lg border-4 border-white">

        <h2 class="mt-4 text-lg font-bold">Panel Dosen</h2>
        <p class="text-green-200 text-sm mt-1">UHN Denpasar</p>
    </div>

    <!-- Menu -->
    <nav class="flex-1 px-4 py-5 space-y-2">
        <a href="{{ route('dosen.dashboard') }}"
           class="flex items-center py-3 px-4 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('dosen.dashboard')
                ? 'bg-green-600 ring-2 ring-yellow-400'
                : 'hover:bg-green-700' }}">
            <span class="mr-3 text-lg">🏠</span>
            Dashboard
        </a>

        <a href="{{ route('dosen.jadwal-mengajar') }}"
           class="flex items-center py-3 px-4 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('dosen.jadwal-mengajar')
                ? 'bg-green-600 ring-2 ring-yellow-400'
                : 'hover:bg-green-700' }}">
            <span class="mr-3 text-lg">📅</span>
            Jadwal Mengajar
        </a>

        <a href="{{ route('dosen.tugas') }}"
           class="flex items-center py-3 px-4 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('dosen.tugas')
                ? 'bg-green-600 ring-2 ring-yellow-400'
                : 'hover:bg-green-700' }}">
            <span class="mr-3 text-lg">📝</span>
            Tugas
        </a>

        <a href="{{ route('dosen.nilai') }}"
           class="flex items-center py-3 px-4 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('dosen.nilai')
                ? 'bg-green-600 ring-2 ring-yellow-400'
                : 'hover:bg-green-700' }}">
            <span class="mr-3 text-lg">⭐</span>
            Nilai
        </a>
    </nav>

    <!-- Footer -->
    <div class="px-4 py-5 border-t border-green-700">
        <div class="text-center mb-4">
            <p class="text-sm font-semibold">{{ Auth::user()->name ?? 'Dosen' }}</p>
            <p class="text-green-200 text-xs">Dosen Pengajar</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center py-3 px-4 bg-red-600 hover:bg-red-700 rounded-xl text-sm font-semibold transition">
                <span class="mr-2 text-lg">🚪</span>
                Logout
            </button>
        </form>
    </div>
</aside>