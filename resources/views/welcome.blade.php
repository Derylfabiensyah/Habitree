<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Habitree — Life-Skill RPG</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-50 font-sans antialiased">
    <!-- Top Navbar -->
    <header class="border-b border-slate-900 bg-slate-950/90 backdrop-blur-md sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-cyan-500 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                    <i data-lucide="sprout" class="w-5 h-5 text-slate-950"></i>
                </div>
                <div>
                    <span class="font-display font-bold text-lg text-slate-50 leading-none block">Habitree</span>
                    <span class="text-[10px] uppercase tracking-widest text-cyan-400 font-semibold">Life-Skill RPG</span>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-900 transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-cyan-400 hover:bg-cyan-300 text-slate-950 shadow-lg shadow-cyan-500/20 transition">
                    Mulai Petualangan
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative overflow-hidden py-16 sm:py-24">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900 border border-slate-800 text-xs font-semibold text-cyan-400 mb-6">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                <span>Gamified Life-Skill &amp; Community Peer-Review</span>
            </div>

            <h1 class="font-display font-bold text-4xl sm:text-5xl lg:text-6xl tracking-tight text-slate-50 max-w-4xl mx-auto leading-tight">
                Ubah Kebiasaan Sehari-hari Menjadi <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-cyan-400 to-emerald-400">Skill Tree RPG</span>
            </h1>

            <p class="mt-6 text-base sm:text-lg text-slate-400 max-w-2xl mx-auto leading-relaxed">
                Habitree membantumu menguasai literasi keuangan, gaya hidup sehat, dan aksi hijau lewat misi praktik nyata. Selesaikan quest, dapatkan validasi komunitas, dan naikkan level karakter hidupmu.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-gradient-to-r from-cyan-400 to-emerald-400 text-slate-950 font-display font-bold text-base shadow-lg shadow-cyan-500/25 hover:scale-[1.02] transition">
                    <i data-lucide="swords" class="w-5 h-5"></i>
                    <span>Buat Karakter Gratis</span>
                </a>
                <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-800 text-slate-100 font-semibold text-base transition">
                    <i data-lucide="log-in" class="w-5 h-5 text-slate-400"></i>
                    <span>Masuk dengan Akun Demo</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 3 RPG Classes -->
    <section class="py-12 border-t border-slate-900">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="font-display font-bold text-2xl sm:text-3xl text-slate-50">Pilih 3 Jalur Skill Tree</h2>
                <p class="text-sm text-slate-400 mt-2">Setiap jalur memiliki 7 node tantangan aplikatif dari fondasi hingga Capstone.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-900 border border-slate-800 hover:border-amber-400/50 rounded-2xl p-6 transition">
                    <div class="w-11 h-11 rounded-xl bg-amber-400/10 border border-amber-400/30 flex items-center justify-center mb-4">
                        <i data-lucide="coins" class="w-6 h-6 text-amber-400"></i>
                    </div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-amber-400">The Strategist</span>
                    <h3 class="font-display font-bold text-xl text-slate-50 mt-1">Literasi Keuangan</h3>
                    <p class="text-sm text-slate-400 mt-2">Audit pengeluaran, anggaran 50/30/20, deteksi latte factor, hingga Financial Blueprint 1 Tahun.</p>
                </div>

                <div class="bg-slate-900 border border-slate-800 hover:border-cyan-400/50 rounded-2xl p-6 transition">
                    <div class="w-11 h-11 rounded-xl bg-cyan-400/10 border border-cyan-400/30 flex items-center justify-center mb-4">
                        <i data-lucide="heart-pulse" class="w-6 h-6 text-cyan-400"></i>
                    </div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-cyan-400">The Vitality</span>
                    <h3 class="font-display font-bold text-xl text-slate-50 mt-1">Gaya Hidup Sehat &amp; Fokus</h3>
                    <p class="text-sm text-slate-400 mt-2">Audit pola tidur, hidrasi harian, piring gizi seimbang, detoks layar, dan fokus Pomodoro.</p>
                </div>

                <div class="bg-slate-900 border border-slate-800 hover:border-emerald-400/50 rounded-2xl p-6 transition">
                    <div class="w-11 h-11 rounded-xl bg-emerald-400/10 border border-emerald-400/30 flex items-center justify-center mb-4">
                        <i data-lucide="leaf" class="w-6 h-6 text-emerald-400"></i>
                    </div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">The Guardian</span>
                    <h3 class="font-display font-bold text-xl text-slate-50 mt-1">Aksi Hijau &amp; Sosial</h3>
                    <p class="text-sm text-slate-400 mt-2">Audit sampah pribadi, starter pack anti-plastik, nol sampah makanan, hingga kampanye mini.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Loop -->
    <section class="py-12 border-t border-slate-900">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6">
                    <div class="font-display font-bold text-cyan-400 text-sm mb-2">01 &bull; PRAKTIK NYATA</div>
                    <h4 class="font-display font-bold text-lg text-slate-100">Kumpulkan Bukti Quest</h4>
                    <p class="text-sm text-slate-400 mt-1.5">Kerjakan tantangan di dunia nyata dan unggah catatan atau foto bukti maksimal 2MB.</p>
                </div>
                <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6">
                    <div class="font-display font-bold text-amber-400 text-sm mb-2">02 &bull; GUILD HALL</div>
                    <h4 class="font-display font-bold text-lg text-slate-100">Konsensus Peer-Review</h4>
                    <p class="text-sm text-slate-400 mt-1.5">2 Approve dari sesama pemain yang sudah lulus quest tersebut akan membuka node berikutnya (+15 XP bagi reviewer).</p>
                </div>
                <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6">
                    <div class="font-display font-bold text-emerald-400 text-sm mb-2">03 &bull; PROGRESI RPG</div>
                    <h4 class="font-display font-bold text-lg text-slate-100">Level, Badge &amp; Leaderboard</h4>
                    <p class="text-sm text-slate-400 mt-1.5">Kumpulkan XP untuk naik level, raih 3 Badge Mastery, dan bersaing di papan peringkat Top 10.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-slate-900 py-8 text-center text-xs text-slate-500">
        Habitree &mdash; Life-Skill RPG &bull; Built for Real-World Growth
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>
</html>
