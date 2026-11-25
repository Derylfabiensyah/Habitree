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

    <!-- Vite Assets (Tailwind v4, DaisyUI, Alpine.js) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Lucide Icons & Canvas Confetti CDN -->
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js" defer></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-50 font-sans antialiased selection:bg-cyan-500/30 selection:text-cyan-200">
    <div class="min-h-screen flex flex-col">
        <!-- Top RPG Navigation Bar -->
        <nav x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-slate-950/90 backdrop-blur-md border-b border-slate-800 print:hidden">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 gap-4">
                    <!-- Brand -->
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0 group">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-cyan-500 flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover:scale-105 transition">
                            <i data-lucide="sprout" class="w-5 h-5 text-slate-950"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-display font-bold text-lg tracking-tight text-slate-50 leading-none">Habitree</span>
                            <span class="text-[10px] uppercase tracking-widest text-cyan-400 font-semibold">Life-Skill RPG</span>
                        </div>
                    </a>

                    <!-- Desktop Navigation Links -->
                    <div class="hidden md:flex items-center gap-1">
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('dashboard') || request()->routeIs('skill-trees.*') ? 'bg-slate-800 text-cyan-400 border border-slate-700' : 'text-slate-300 hover:text-white hover:bg-slate-900' }}">
                            <i data-lucide="git-fork" class="w-4 h-4"></i>
                            <span>Skill Tree</span>
                        </a>

                        @if(Route::has('reviews.index'))
                            <a href="{{ route('reviews.index') }}"
                               class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('reviews.*') ? 'bg-slate-800 text-amber-400 border border-slate-700' : 'text-slate-300 hover:text-white hover:bg-slate-900' }}">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                                <span>Guild Hall</span>
                            </a>
                        @endif

                        @if(Route::has('profile.rpg'))
                            <a href="{{ route('profile.rpg') }}"
                               class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('profile.rpg') ? 'bg-slate-800 text-emerald-400 border border-slate-700' : 'text-slate-300 hover:text-white hover:bg-slate-900' }}">
                                <i data-lucide="trophy" class="w-4 h-4"></i>
                                <span>Profil & Leaderboard</span>
                            </a>
                        @endif
                    </div>

                    <!-- RPG Status Bar + Account Actions -->
                    @auth
                        @php
                            $authUser = auth()->user();
                            $xp = (int) ($authUser->xp ?? 0);
                            $level = (int) ($authUser->level ?? 1);
                            $currentFloorXp = (int) (pow(max(0, $level - 1), 2) * 100);
                            $nextLevelXp = (int) (pow($level, 2) * 100);
                            $span = max(1, $nextLevelXp - $currentFloorXp);
                            $progressPct = (int) min(100, max(0, round((($xp - $currentFloorXp) / $span) * 100)));
                            $initial = strtoupper(mb_substr($authUser->name, 0, 1));
                        @endphp
                        <div class="hidden md:flex items-center gap-3">
                            <!-- Status Bar RPG -->
                            <a href="{{ Route::has('profile.rpg') ? route('profile.rpg') : route('dashboard') }}"
                               class="flex items-center gap-3 bg-slate-900 border border-slate-800 hover:border-slate-700 px-3.5 py-1.5 rounded-full transition"
                               title="{{ $authUser->primary_class ?? 'Novice Explorer' }} — {{ $xp }} / {{ $nextLevelXp }} XP">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-amber-400 to-cyan-400 text-slate-950 font-display font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $initial }}
                                </div>
                                <span class="font-display font-bold text-amber-400 text-sm whitespace-nowrap">Lv. {{ $level }}</span>
                                <progress class="progress progress-info w-24 h-2 bg-slate-800" value="{{ $progressPct }}" max="100"></progress>
                                <span class="font-display text-xs text-slate-300 font-semibold whitespace-nowrap">{{ number_format($xp) }} XP</span>
                            </a>

                            <form method="POST"
                                  action="{{ route('logout') }}"
                                  x-data="{ loggingOut: false }"
                                  @submit="loggingOut = true">
                                @csrf
                                <button type="submit"
                                        :disabled="loggingOut"
                                        class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-red-400 hover:bg-slate-900 border border-slate-800 hover:border-red-500/30 transition cursor-pointer disabled:opacity-50"
                                        title="Keluar">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    <span x-text="loggingOut ? 'Keluar...' : 'Keluar'"></span>
                                </button>
                            </form>
                        </div>
                    @endauth

                    <!-- Mobile Menu Toggle -->
                    <button @click="mobileOpen = !mobileOpen"
                            type="button"
                            class="md:hidden p-2 rounded-xl text-slate-300 hover:text-white hover:bg-slate-900 border border-slate-800">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer -->
            <div x-show="mobileOpen" x-transition class="md:hidden border-t border-slate-800 bg-slate-900/95 px-4 py-4 space-y-3" style="display: none;">
                @auth
                    <div class="flex items-center justify-between bg-slate-950 border border-slate-800 rounded-2xl p-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-amber-400 to-cyan-400 text-slate-950 font-display font-bold text-sm flex items-center justify-center">
                                {{ $initial }}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-slate-50">{{ $authUser->name }}</div>
                                <div class="text-xs text-slate-400">{{ $authUser->primary_class ?? 'Novice Explorer' }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-display font-bold text-amber-400 text-sm">Lv. {{ $level }}</div>
                            <div class="font-display text-xs text-slate-300">{{ number_format($xp) }} XP</div>
                        </div>
                    </div>
                    <progress class="progress progress-info w-full h-2 bg-slate-800" value="{{ $progressPct }}" max="100"></progress>
                @endauth

                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('dashboard') || request()->routeIs('skill-trees.*') ? 'bg-slate-800 text-cyan-400' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i data-lucide="git-fork" class="w-4 h-4"></i>
                        <span>Skill Tree</span>
                    </a>
                    @if(Route::has('reviews.index'))
                        <a href="{{ route('reviews.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('reviews.*') ? 'bg-slate-800 text-amber-400' : 'text-slate-300 hover:bg-slate-800' }}">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            <span>Guild Hall</span>
                        </a>
                    @endif
                    @if(Route::has('profile.rpg'))
                        <a href="{{ route('profile.rpg') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('profile.rpg') ? 'bg-slate-800 text-emerald-400' : 'text-slate-300 hover:bg-slate-800' }}">
                            <i data-lucide="trophy" class="w-4 h-4"></i>
                            <span>Profil & Leaderboard</span>
                        </a>
                    @endif
                </div>

                @auth
                    <form method="POST"
                          action="{{ route('logout') }}"
                          x-data="{ loggingOut: false }"
                          @submit="loggingOut = true"
                          class="pt-2 border-t border-slate-800">
                        @csrf
                        <button type="submit"
                                :disabled="loggingOut"
                                class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-sm font-medium text-red-400 bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 transition cursor-pointer disabled:opacity-50">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span x-text="loggingOut ? 'Keluar...' : 'Keluar'"></span>
                        </button>
                    </form>
                @endauth
            </div>
        </nav>

        <!-- Flash Notifications -->
        <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4 space-y-2">
            @if(session('success'))
                <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-950/60 border border-emerald-500/40 text-emerald-200 text-sm">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-center gap-3 p-4 rounded-2xl bg-red-950/60 border border-red-500/40 text-red-200 text-sm">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-400 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-2xl bg-red-950/60 border border-red-500/40 text-red-200 text-sm">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-red-400"></i>
                        <span>Periksa kembali input kamu:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs text-red-300">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Main Content -->
        <main class="flex-1 py-6">
            @yield('content')
            {{ $slot ?? '' }}
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-900 py-6 text-center text-xs text-slate-500 print:hidden">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                Habitree &mdash; Gamified Life-Skill RPG &bull; Bangun kebiasaan nyata, naik level bersama komunitas.
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }

            @if(session('level_up') || session('boss_cleared'))
                if (window.confetti) {
                    window.confetti({
                        particleCount: 110,
                        spread: 75,
                        origin: { y: 0.6 },
                        colors: ['#22D3EE', '#FBBF24', '#34D399']
                    });
                }
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>
