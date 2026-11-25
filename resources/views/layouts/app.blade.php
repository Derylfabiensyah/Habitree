<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark" class="dark bg-[#070B14]">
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
<body class="min-h-screen bg-transparent text-slate-50 font-sans antialiased selection:bg-cyan-500/30 selection:text-cyan-200 overflow-x-hidden">
    <!-- Ambient Glow (latar belakang global) -->
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden print:hidden" aria-hidden="true">
        <div class="absolute -top-40 -left-40 w-[36rem] h-[36rem] rounded-full bg-gradient-to-br from-cyan-500 to-amber-500 opacity-20 blur-3xl"></div>
        <div class="absolute -bottom-48 -right-40 w-[34rem] h-[34rem] rounded-full bg-emerald-500 opacity-20 blur-3xl"></div>
    </div>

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

            $navClassTheme = match ($authUser->primary_class) {
                'The Strategist' => [
                    'ring' => 'ring-amber-400',
                    'avatar' => 'from-amber-400 to-orange-500',
                    'level' => 'text-amber-400',
                    'bar' => 'bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.75)]',
                ],
                'The Vitality' => [
                    'ring' => 'ring-cyan-400',
                    'avatar' => 'from-cyan-400 to-sky-500',
                    'level' => 'text-cyan-400',
                    'bar' => 'bg-cyan-400 shadow-[0_0_8px_rgba(34,211,238,0.75)]',
                ],
                'The Guardian' => [
                    'ring' => 'ring-emerald-400',
                    'avatar' => 'from-emerald-400 to-teal-500',
                    'level' => 'text-emerald-400',
                    'bar' => 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.75)]',
                ],
                default => [
                    'ring' => 'ring-slate-500',
                    'avatar' => 'from-cyan-400 to-emerald-400',
                    'level' => 'text-cyan-400',
                    'bar' => 'bg-cyan-400 shadow-[0_0_8px_rgba(34,211,238,0.75)]',
                ],
            };

            // Jumlah antrean Guild Hall untuk badge navbar (logika sama dengan PeerReviewController@index)
            // shortcut: query diduplikasi di layout, pindahkan ke query scope jika logika antrean berubah
            $navMasteredNodeIds = \App\Models\Submission::query()
                ->where('user_id', $authUser->id)
                ->where('status', \App\Models\Submission::STATUS_APPROVED)
                ->pluck('node_id');

            $pendingReviewCount = $navMasteredNodeIds->isEmpty() ? 0 : \App\Models\Submission::query()
                ->where('status', \App\Models\Submission::STATUS_PENDING)
                ->where('user_id', '!=', $authUser->id)
                ->whereIn('node_id', $navMasteredNodeIds)
                ->whereDoesntHave('peerReviews', fn ($q) => $q->where('reviewer_id', $authUser->id))
                ->count();
        @endphp
    @endauth

    @php
        $navItems = [
            ['route' => 'dashboard', 'active' => request()->routeIs('dashboard') || request()->routeIs('skill-trees.*'), 'icon' => 'git-fork', 'label' => 'Skill Tree', 'accent' => 'text-cyan-400'],
            ['route' => 'reviews.index', 'active' => request()->routeIs('reviews.*'), 'icon' => 'shield-check', 'label' => 'Guild Hall', 'accent' => 'text-amber-400'],
            ['route' => 'profile.rpg', 'active' => request()->routeIs('profile.rpg') || request()->routeIs('profile.certificate'), 'icon' => 'trophy', 'label' => 'Profil & Leaderboard', 'accent' => 'text-emerald-400'],
        ];
    @endphp

    <div class="min-h-screen flex flex-col">
        <!-- Navbar Sticky Glassmorphism -->
        <nav x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-[#0B1120]/80 backdrop-blur-xl border-b border-white/[0.08] print:hidden">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 gap-4">
                    <!-- Kiri: Brand -->
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0 group">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-cyan-500 flex items-center justify-center shadow-[0_0_20px_-4px_rgba(16,185,129,0.6)] group-hover:scale-105 transition">
                            <i data-lucide="sprout" class="w-5 h-5 text-slate-950"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-display font-bold text-lg tracking-tight text-white leading-none">Habitree</span>
                            <span class="text-[10px] tracking-widest uppercase text-slate-400 mt-0.5">Life-Skill RPG</span>
                        </div>
                    </a>

                    <!-- Tengah: Pill Navigation -->
                    <div class="hidden md:flex items-center gap-1 bg-slate-900/90 p-1 rounded-xl border border-white/[0.06]">
                        @foreach($navItems as $item)
                            <a href="{{ route($item['route']) }}"
                               @if($item['active']) aria-current="page" @endif
                               class="flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-sm font-medium transition {{ $item['active'] ? 'bg-white/[0.08] text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 {{ $item['active'] ? $item['accent'] : '' }}"></i>
                                <span>{{ $item['label'] }}</span>
                                @if($item['route'] === 'reviews.index' && ($pendingReviewCount ?? 0) > 0)
                                    <span class="min-w-5 h-5 px-1.5 rounded-full bg-amber-400 text-slate-950 text-[10px] font-bold flex items-center justify-center"
                                          aria-label="{{ $pendingReviewCount }} review menunggu">
                                        {{ $pendingReviewCount }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>

                    <!-- Kanan: Mini Character HUD + Logout -->
                    @auth
                        <div class="hidden md:flex items-center gap-2">
                            <a href="{{ route('profile.rpg') }}"
                               class="hidden lg:flex items-center gap-3 bg-slate-900/90 border border-white/10 hover:border-white/20 rounded-full pl-2 pr-4 py-1.5 transition"
                               title="{{ $authUser->primary_class ?? 'Novice Explorer' }} — {{ $xp }} / {{ $nextLevelXp }} XP">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br {{ $navClassTheme['avatar'] }} ring-2 {{ $navClassTheme['ring'] }} ring-offset-2 ring-offset-slate-900 text-slate-950 font-display font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $initial }}
                                </div>
                                <span class="font-display font-bold {{ $navClassTheme['level'] }} text-sm whitespace-nowrap">Lv. {{ $level }}</span>
                                <div class="w-20 h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $navClassTheme['bar'] }}" style="width: {{ $progressPct }}%"></div>
                                </div>
                                <span class="font-display text-xs text-slate-300 font-semibold whitespace-nowrap">{{ number_format($xp) }} XP</span>
                            </a>

                            <form method="POST"
                                  action="{{ route('logout') }}"
                                  x-data="{ loggingOut: false }"
                                  @submit="loggingOut = true">
                                @csrf
                                <button type="submit"
                                        :disabled="loggingOut"
                                        class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-rose-400 hover:bg-white/[0.04] border border-white/[0.06] hover:border-rose-500/30 transition cursor-pointer disabled:opacity-50"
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
                            aria-label="Buka menu navigasi"
                            :aria-expanded="mobileOpen"
                            class="md:hidden p-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/[0.04] border border-white/[0.08] cursor-pointer">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer -->
            <div x-show="mobileOpen" x-transition class="md:hidden border-t border-white/[0.06] bg-[#0B1120]/95 px-4 py-4 space-y-3" style="display: none;">
                @auth
                    <div class="flex items-center justify-between bg-slate-900/90 border border-white/10 rounded-2xl p-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br {{ $navClassTheme['avatar'] }} ring-2 {{ $navClassTheme['ring'] }} ring-offset-2 ring-offset-slate-900 text-slate-950 font-display font-bold text-sm flex items-center justify-center">
                                {{ $initial }}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-white">{{ $authUser->name }}</div>
                                <div class="text-xs text-slate-400">{{ $authUser->primary_class ?? 'Novice Explorer' }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-display font-bold {{ $navClassTheme['level'] }} text-sm">Lv. {{ $level }}</div>
                            <div class="font-display text-xs text-slate-300">{{ number_format($xp) }} XP</div>
                        </div>
                    </div>
                    <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $navClassTheme['bar'] }}" style="width: {{ $progressPct }}%"></div>
                    </div>
                @endauth

                <div class="space-y-1">
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ $item['active'] ? 'bg-white/[0.08] text-white' : 'text-slate-300 hover:bg-white/[0.04]' }}">
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 {{ $item['active'] ? $item['accent'] : '' }}"></i>
                            <span class="flex-1">{{ $item['label'] }}</span>
                            @if($item['route'] === 'reviews.index' && ($pendingReviewCount ?? 0) > 0)
                                <span class="min-w-5 h-5 px-1.5 rounded-full bg-amber-400 text-slate-950 text-[10px] font-bold flex items-center justify-center">{{ $pendingReviewCount }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>

                @auth
                    <form method="POST"
                          action="{{ route('logout') }}"
                          x-data="{ loggingOut: false }"
                          @submit="loggingOut = true"
                          class="pt-2 border-t border-white/[0.06]">
                        @csrf
                        <button type="submit"
                                :disabled="loggingOut"
                                class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-sm font-medium text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 transition cursor-pointer disabled:opacity-50">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span x-text="loggingOut ? 'Keluar...' : 'Keluar'"></span>
                        </button>
                    </form>
                @endauth
            </div>
        </nav>

        <!-- Flash Notifications -->
        <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4 space-y-2 print:hidden">
            @if(session('success'))
                <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 text-sm backdrop-blur-md" role="status">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-center gap-3 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-200 text-sm backdrop-blur-md" role="alert">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-400 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-200 text-sm backdrop-blur-md" role="alert">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-400"></i>
                        <span>Periksa kembali input kamu:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-300">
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
        <footer class="border-t border-white/[0.06] py-6 text-center text-xs text-slate-500 print:hidden">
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
