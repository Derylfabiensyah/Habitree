<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light" class="bg-[#FAF6EE]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Habitree — Jurnal Kebiasaan Harian')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/habitree-favicon.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body class="min-h-screen bg-[#FAF6EE] text-[#1C1917] font-sans antialiased selection:bg-[#DCFCE7] selection:text-[#15803D]">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3 mb-6 group">
            <img src="{{ asset('images/logo/habitree-mark.svg') }}"
                 alt="Logo Habitree"
                 class="w-11 h-11 rounded-2xl border border-[#E5DDD0] shadow-sm group-hover:scale-105 transition">
            <div>
                <div class="font-bold text-2xl tracking-tight text-[#1C1917] leading-none">
                    Habi<span class="text-[#15803D]">tree</span>
                </div>
                <div class="text-xs font-medium text-[#57534E] mt-1">Jurnal Kebiasaan Harian</div>
            </div>
        </a>

        <div class="w-full max-w-md bg-white border border-[#E5DDD0] rounded-2xl p-6 sm:p-8 shadow-sm">
            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>
</html>
