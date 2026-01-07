<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Jadwal Kuliah')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- NOTE: hapus ini saat production (cukup Vite) --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-full bg-gradient-to-br from-blue-950 to-indigo-900 text-white text-sm md:text-base">
    <div class="min-h-screen flex">

        @auth
            <!-- SIDEBAR DESKTOP -->
            <div class="hidden md:block w-64 lg:w-72 shrink-0">
                <div class="h-screen sticky top-0 overflow-y-auto">
                    @if(auth()->user()->role == 'admin')
                        @include('admin.partials.sidebar')
                    @elseif(auth()->user()->role == 'dosen')
                        @include('dosen.partials.sidebar')
                    @elseif(auth()->user()->role == 'mahasiswa')
                        @include('mahasiswa.partials.sidebar')
                    @else
                        <aside class="w-64 lg:w-72 bg-black/80 p-6 text-center flex flex-col justify-center">
                            <p class="text-xl md:text-2xl font-bold text-red-500">Role tidak dikenali!</p>
                            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                                @csrf
                                <button type="submit" class="bg-red-600 hover:bg-red-700 px-6 py-3 rounded-xl text-base font-bold">
                                    Logout
                                </button>
                            </form>
                        </aside>
                    @endif
                </div>
            </div>
        @endauth

        <!-- MAIN CONTENT -->
        <main class="flex-1 min-w-0">

            @auth
                <!-- HEADER MOBILE (tampil hanya di HP) -->
                <div class="md:hidden sticky top-0 z-50 bg-black/30 backdrop-blur border-b border-white/10">
                    <div class="px-4 py-3 flex items-center justify-between">
                        <div class="font-bold text-sm">
                            @yield('title', 'Dashboard')
                        </div>
                        <button
                            type="button"
                            onclick="document.getElementById('mobileSidebar').classList.remove('hidden')"
                            class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/15 transition"
                        >
                            ☰
                        </button>
                    </div>
                </div>

                <!-- MOBILE SIDEBAR OVERLAY -->
                <div id="mobileSidebar" class="hidden md:hidden fixed inset-0 z-50">
                    <div class="absolute inset-0 bg-black/60" onclick="document.getElementById('mobileSidebar').classList.add('hidden')"></div>

                    <div class="absolute inset-y-0 left-0 w-72 max-w-[85%] overflow-y-auto">
                        <div class="p-3">
                            <button
                                type="button"
                                onclick="document.getElementById('mobileSidebar').classList.add('hidden')"
                                class="w-full mb-3 px-4 py-3 rounded-xl bg-white/10 hover:bg-white/15 transition text-left"
                            >
                                ✕ Tutup
                            </button>
                        </div>

                        @if(auth()->user()->role == 'admin')
                            @include('admin.partials.sidebar')
                        @elseif(auth()->user()->role == 'dosen')
                            @include('dosen.partials.sidebar')
                        @elseif(auth()->user()->role == 'mahasiswa')
                            @include('mahasiswa.partials.sidebar')
                        @endif
                    </div>
                </div>
            @endauth

            <div class="p-4 md:p-6 lg:p-8">
                <!-- Konten tidak melebar banget -->
                <div class="max-w-6xl mx-auto">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
</body>
</html>