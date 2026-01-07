<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FIX: Biar teks input/select/textarea terlihat (gelap) -->
    <style>
        input, select, textarea {
            color: #111827 !important;            /* teks gelap */
            background-color: #ffffff !important; /* background putih */
        }
        input::placeholder, textarea::placeholder {
            color: #6b7280 !important;            /* placeholder abu */
            opacity: 1;
        }
        /* kalau pakai Tailwind ring/focus, tetap enak dilihat */
        input:focus, select:focus, textarea:focus {
            outline: none;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')  <!-- Navbar dengan logo centered -->

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>