<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-900 to-indigo-900 px-4">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8">
            <!-- Logo & Judul -->
            <div class="text-center mb-8">
                <img src="{{ asset('images/logo-uhn.jpeg') }}"
                     alt="Logo UHN"
                     class="w-24 mx-auto mb-4 rounded-full shadow border-4 border-yellow-400">

                <h2 class="text-2xl font-black text-blue-900">
                    Portal Jadwal Kuliah
                </h2>

                <p class="text-sm text-gray-600 mt-1">
                    Universitas Hindu Negeri Denpasar
                </p>

                <p class="text-sm text-gray-500 mt-3">
                    Masuk dengan NIM / Email
                </p>
            </div>

            <!-- Status session -->
            <x-auth-session-status class="mb-4 text-center text-sm" :status="session('status')" />

            <!-- Pesan error -->
            @if ($errors->has('login'))
                <div class="mb-4 p-3 bg-red-100 border border-red-300 rounded-xl text-center">
                    <p class="text-sm font-semibold text-red-700">
                        NIM/Email atau password salah
                    </p>
                </div>
            @endif

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- NIM / Email -->
                <div class="mb-5">
                    <x-input-label for="login" value="NIM / Email"
                        class="text-sm font-semibold text-blue-900" />

                    <x-text-input
                        id="login"
                        name="login"
                        type="text"
                        class="block w-full mt-2 px-4 py-3 text-sm border-2 border-blue-300 rounded-xl focus:ring-2 focus:ring-blue-400"
                        :value="old('login')"
                        required
                        autofocus />

                    <x-input-error :messages="$errors->get('login')" class="mt-1 text-xs" />
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <x-input-label for="password-login" value="Password"
                        class="text-sm font-semibold text-blue-900" />

                    <div class="relative mt-2">
                        <input
                            id="password-login"
                            name="password"
                            type="password"
                            class="block w-full px-4 py-3 pr-12 text-sm border-2 border-blue-300 rounded-xl focus:ring-2 focus:ring-blue-400"
                            required />

                        <button type="button"
                                onclick="togglePasswordLogin()"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-blue-700">
                            <svg id="eye-open-login" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5
                                c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7
                                -4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eye-closed-login" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                </div>

                <!-- Remember -->
                <div class="flex items-center mb-6">
                    <input type="checkbox" id="remember" name="remember"
                           class="h-4 w-4 rounded border-blue-400">
                    <label for="remember" class="ml-2 text-sm text-gray-700">
                        Ingat saya
                    </label>
                </div>

                <!-- Tombol Login -->
                <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl text-lg font-bold transition">
                    Login
                </button>

                <!-- Register -->
                <p class="mt-6 text-center text-sm text-gray-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                       class="font-semibold text-blue-600 hover:underline">
                        Daftar
                    </a>
                </p>
            </form>
        </div>
    </div>

    <script>
        function togglePasswordLogin() {
            const p = document.getElementById('password-login');
            const open = document.getElementById('eye-open-login');
            const close = document.getElementById('eye-closed-login');

            if (p.type === 'password') {
                p.type = 'text';
                open.classList.remove('hidden');
                close.classList.add('hidden');
            } else {
                p.type = 'password';
                open.classList.add('hidden');
                close.classList.remove('hidden');
            }
        }
    </script>
</x-guest-layout>