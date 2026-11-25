<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Habitree — Life-Skill RPG')</title>

    <!-- Google Fonts: Space Grotesk & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-50 font-sans antialiased selection:bg-cyan-500/30 selection:text-cyan-200 relative overflow-x-hidden">
    <!-- Ambient Dark RPG Glow -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute -top-32 left-1/4 w-96 h-96 rounded-full bg-cyan-500/10 blur-3xl"></div>
        <div class="absolute -bottom-32 right-1/4 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
    </div>

    <div class="relative min-h-screen flex flex-col justify-center items-center px-4 py-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3 mb-6 group">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-400 to-cyan-500 flex items-center justify-center shadow-lg shadow-emerald-500/25 group-hover:scale-105 transition">
                <i data-lucide="sprout" class="w-6 h-6 text-slate-950"></i>
            </div>
            <div>
                <div class="font-display font-bold text-2xl tracking-tight text-slate-50 leading-none">Habitree</div>
                <div class="text-xs uppercase tracking-widest text-cyan-400 font-semibold mt-0.5">Life-Skill RPG</div>
            </div>
        </a>

        <div class="w-full max-w-md bg-slate-900/80 backdrop-blur-xl border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/50">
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
