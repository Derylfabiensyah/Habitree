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

    <!-- Vite Assets (Tailwind v4, DaisyUI, Alpine.js) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Lucide Icons & Canvas Confetti CDN -->
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js" defer></script>
</head>
<body class="min-h-screen bg-[#FAF6EE] text-[#1C1917] font-sans antialiased selection:bg-[#DCFCE7] selection:text-[#15803D] overflow-x-hidden">
    @auth
        @php
            $authUser = auth()->user();
            $points = (int) ($authUser->xp ?? 0);
            $initial = strtoupper(mb_substr($authUser->name, 0, 1));
            $focusLabel = $authUser->focusLabel();

            // Jumlah refleksi di Lingkar Apresiasi yang belum diapresiasi pengguna (ringan untuk badge nav)
            $pendingCircleCount = \App\Models\Submission::query()
                ->where('status', \App\Models\Submission::STATUS_APPROVED)
                ->where('shared_to_circle', true)
                ->where('user_id', '!=', $authUser->id)
                ->whereDoesntHave('peerReviews', fn ($q) => $q->where('reviewer_id', $authUser->id))
                ->count();
        @endphp
    @endauth

    @php
        $navItems = [
            ['route' => 'dashboard', 'active' => request()->routeIs('dashboard'), 'icon' => 'sun', 'label' => 'Hari Ini', 'mobileLabel' => 'Hari Ini'],
            ['route' => 'skill-trees.show', 'active' => request()->routeIs('skill-trees.*'), 'icon' => 'sprout', 'label' => 'Jalur Tumbuh', 'mobileLabel' => 'Jalur'],
            ['route' => 'reviews.index', 'active' => request()->routeIs('reviews.*'), 'icon' => 'heart-handshake', 'label' => 'Lingkar Apresiasi', 'mobileLabel' => 'Lingkar'],
            ['route' => 'profile.rpg', 'active' => request()->routeIs('profile.*'), 'icon' => 'book-open', 'label' => 'Jurnal & Sertifikat', 'mobileLabel' => 'Jurnal'],
        ];
    @endphp

    <div x-data="{ mobileDrawerOpen: false }" class="min-h-screen flex flex-col">
        <!-- Desktop C4: Fixed Left Sidebar -->
        <aside class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 bg-white border-r border-[#E5DDD0] z-30 print:hidden">
            <div class="flex flex-col h-full px-4 py-6">
                <!-- Brand Lockup -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2 mb-8 group">
                    <img src="{{ asset('images/logo/habitree-mark.svg') }}"
                         alt="Logo Habitree"
                         class="w-9 h-9 rounded-xl border border-[#E5DDD0] group-hover:scale-105 transition">
                    <div>
                        <div class="font-bold text-xl tracking-tight text-[#1C1917] leading-none">
                            Habi<span class="text-[#15803D]">tree</span>
                        </div>
                        <div class="text-[11px] font-medium text-[#57534E] mt-1">Jurnal Kebiasaan</div>
                    </div>
                </a>

                <!-- Primary Navigation -->
                <nav class="flex-1 space-y-1.5" aria-label="Navigasi Utama">
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           @if($item['active']) aria-current="page" @endif
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ $item['active'] ? 'bg-[#DCFCE7] text-[#15803D]' : 'text-[#57534E] hover:bg-[#F4EFE6] hover:text-[#1C1917]' }}">
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
                            <span class="flex-1">{{ $item['label'] }}</span>
                            @if($item['route'] === 'reviews.index' && ($pendingCircleCount ?? 0) > 0)
                                <span class="min-w-5 h-5 px-1.5 rounded-full bg-[#C2410C] text-white text-[10px] font-bold flex items-center justify-center">
                                    {{ $pendingCircleCount }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <!-- User Summary Card & Logout -->
                @auth
                    <div class="pt-4 mt-4 border-t border-[#E5DDD0] space-y-3">
                        <a href="{{ route('profile.rpg') }}"
                           class="flex items-center gap-3 p-3 rounded-2xl bg-[#FAF6EE] border border-[#E5DDD0] hover:border-[#15803D]/40 transition">
                            <div class="w-9 h-9 rounded-full bg-[#DCFCE7] text-[#15803D] font-bold text-sm flex items-center justify-center shrink-0">
                                {{ $initial }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-bold text-[#1C1917] truncate">{{ $authUser->name }}</div>
                                <div class="text-[11px] text-[#57534E] truncate">{{ $focusLabel }}</div>
                                <div class="text-[11px] font-semibold text-[#15803D] mt-0.5">{{ number_format($points) }} Poin Tumbuh</div>
                            </div>
                        </a>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('profile.edit') }}"
                               class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#57534E] hover:text-[#1C1917] bg-[#F4EFE6] hover:bg-[#E5DDD0]/60 transition">
                                <i data-lucide="settings" class="w-3.5 h-3.5"></i>
                                <span>Akun</span>
                            </a>

                            <form method="POST"
                                  action="{{ route('logout') }}"
                                  x-data="{ loggingOut: false }"
                                  @submit="loggingOut = true"
                                  class="flex-1">
                                @csrf
                                <button type="submit"
                                        :disabled="loggingOut"
                                        class="w-full flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#C2410C] bg-[#C2410C]/10 hover:bg-[#C2410C]/15 transition cursor-pointer disabled:opacity-50">
                                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                                    <span x-text="loggingOut ? 'Keluar...' : 'Keluar'"></span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </aside>

        <!-- Mobile C4.1: Top Bar + Hamburger Drawer -->
        <header class="md:hidden sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-[#E5DDD0] print:hidden">
            <div class="flex items-center justify-between h-14 px-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo/habitree-mark.svg') }}"
                         alt="Logo Habitree"
                         class="w-8 h-8 rounded-lg border border-[#E5DDD0]">
                    <span class="font-bold text-lg tracking-tight text-[#1C1917]">
                        Habi<span class="text-[#15803D]">tree</span>
                    </span>
                </a>

                <div class="flex items-center gap-2">
                    @auth
                        <span class="px-2.5 py-1 rounded-full bg-[#DCFCE7] text-[#15803D] text-xs font-bold">
                            {{ number_format($points) }} Poin
                        </span>
                    @endauth
                    <button @click="mobileDrawerOpen = !mobileDrawerOpen"
                            type="button"
                            aria-label="Buka menu"
                            :aria-expanded="mobileDrawerOpen"
                            class="p-2 rounded-xl text-[#1C1917] bg-[#F4EFE6] border border-[#E5DDD0] cursor-pointer">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Hamburger Drawer -->
            <div x-show="mobileDrawerOpen"
                 x-transition
                 @click.outside="mobileDrawerOpen = false"
                 class="border-t border-[#E5DDD0] bg-white px-4 py-4 space-y-3"
                 style="display: none;">
                @auth
                    <div class="flex items-center gap-3 p-3 rounded-2xl bg-[#FAF6EE] border border-[#E5DDD0]">
                        <div class="w-10 h-10 rounded-full bg-[#DCFCE7] text-[#15803D] font-bold text-sm flex items-center justify-center shrink-0">
                            {{ $initial }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-bold text-[#1C1917] truncate">{{ $authUser->name }}</div>
                            <div class="text-xs text-[#57534E] truncate">{{ $focusLabel }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold text-[#15803D]">{{ number_format($points) }} Poin</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold text-[#1C1917] bg-[#F4EFE6] border border-[#E5DDD0]">
                            <i data-lucide="settings" class="w-4 h-4"></i>
                            <span>Pengaturan Akun</span>
                        </a>

                        <form method="POST"
                              action="{{ route('logout') }}"
                              x-data="{ loggingOut: false }"
                              @submit="loggingOut = true">
                            @csrf
                            <button type="submit"
                                    :disabled="loggingOut"
                                    class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold text-[#C2410C] bg-[#C2410C]/10 border border-[#C2410C]/20 cursor-pointer disabled:opacity-50">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                <span x-text="loggingOut ? 'Keluar...' : 'Keluar'"></span>
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </header>

        <!-- Main Workspace (offset for Desktop C4 sidebar, bottom padded for Mobile C4.1 tab bar) -->
        <div class="flex-1 flex flex-col md:pl-64 pb-24 md:pb-10">
            <!-- Flash Notifications -->
            <div class="max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4 space-y-2 print:hidden">
                @if(session('success'))
                    <div class="flex items-center gap-3 p-4 rounded-2xl bg-[#DCFCE7] border border-[#15803D]/25 text-[#14532D] text-sm font-medium" role="status">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-[#15803D] shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flex items-center gap-3 p-4 rounded-2xl bg-[#FEF2F2] border border-[#DC2626]/25 text-[#991B1B] text-sm font-medium" role="alert">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-[#DC2626] shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 rounded-2xl bg-[#FEF2F2] border border-[#DC2626]/25 text-[#991B1B] text-sm" role="alert">
                        <div class="flex items-center gap-2 font-semibold mb-1">
                            <i data-lucide="alert-triangle" class="w-4 h-4 text-[#DC2626]"></i>
                            <span>Periksa kembali isian kamu:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main class="flex-1 py-6">
                @yield('content')
                {{ $slot ?? '' }}
            </main>

            <footer class="border-t border-[#E5DDD0] py-5 text-center text-xs text-[#57534E] print:hidden">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                    Habitree &mdash; Jurnal Kebiasaan Harian &bull; Rawat kebiasaan baikmu, satu hari pada satu waktu.
                </div>
            </footer>
        </div>

        <!-- Mobile C4.1: Fixed Bottom Tab Bar -->
        <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E5DDD0] print:hidden" aria-label="Navigasi Bawah">
            <div class="grid grid-cols-4 h-16 px-1">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @if($item['active']) aria-current="page" @endif
                       class="relative flex flex-col items-center justify-center gap-1 text-[11px] font-semibold transition {{ $item['active'] ? 'text-[#15803D]' : 'text-[#57534E]' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5"></i>
                        <span>{{ $item['mobileLabel'] }}</span>
                        @if($item['route'] === 'reviews.index' && ($pendingCircleCount ?? 0) > 0)
                            <span class="absolute top-2 right-5 min-w-4 h-4 px-1 rounded-full bg-[#C2410C] text-white text-[9px] font-bold flex items-center justify-center">
                                {{ $pendingCircleCount }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        </nav>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }

            @if(session('level_up') || session('boss_cleared'))
                if (window.confetti) {
                    window.confetti({
                        particleCount: 100,
                        spread: 75,
                        origin: { y: 0.6 },
                        colors: ['#15803D', '#22C55E', '#C2410C', '#F59E0B']
                    });
                }
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>
