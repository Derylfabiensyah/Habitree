<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light" class="bg-[#FAF6EE]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Habitree — Jurnal Kebiasaan Harian</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/habitree-favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body class="min-h-screen bg-[#FAF6EE] text-[#1C1917] font-sans antialiased">
    <!-- Top Navbar -->
    <header class="border-b border-[#E5DDD0] bg-white/90 backdrop-blur-md sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo/habitree-mark.svg') }}"
                     alt="Logo Habitree"
                     class="w-9 h-9 rounded-xl border border-[#E5DDD0]">
                <div>
                    <span class="font-bold text-lg text-[#1C1917] leading-none block">
                        Habi<span class="text-[#15803D]">tree</span>
                    </span>
                    <span class="text-[11px] text-[#57534E] font-medium">Jurnal Kebiasaan Harian</span>
                </div>
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-[#57534E] hover:text-[#1C1917] hover:bg-[#F4EFE6] transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-[#15803D] hover:bg-[#166534] text-white shadow-xs transition">
                    Mulai Gratis
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="py-12 sm:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#DCFCE7] text-xs font-semibold text-[#15803D] mb-5">
                        <i data-lucide="sprout" class="w-3.5 h-3.5"></i>
                        <span>Check-in 5 Detik &bull; Jalur Tumbuh &bull; Lingkar Apresiasi</span>
                    </div>

                    <h1 class="font-bold text-3xl sm:text-5xl tracking-tight text-[#1C1917] leading-tight">
                        Rawat Kebiasaan Kecil, Tumbuh Bersama <span class="text-[#15803D]">Pohon Harianmu</span>
                    </h1>

                    <p class="mt-5 text-base sm:text-lg text-[#57534E] max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Habitree membantumu menjaga pola tidur, mengatur pengeluaran harian, dan melakukan aksi hijau secara konsisten tanpa tekanan. Cukup check-in 5 detik setiap hari, tuntaskan jalur tumbuh, dan saling semangati di Lingkar Apresiasi.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3">
                        <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-bold text-sm shadow-sm transition">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            <span>Mulai Jurnal Kebiasaan</span>
                        </a>
                        <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white hover:bg-[#F4EFE6] border border-[#E5DDD0] text-[#1C1917] font-semibold text-sm transition">
                            <i data-lucide="log-in" class="w-4 h-4 text-[#57534E]"></i>
                            <span>Masuk dengan Akun Demo</span>
                        </a>
                    </div>
                </div>

                <!-- Mascot Showcase -->
                <div class="lg:col-span-5">
                    <div class="bg-[#ECFDF5] border border-[#E5DDD0] rounded-3xl p-6 text-center shadow-sm">
                        <img src="{{ asset('images/mascot/habitree-happy.jpg') }}"
                             alt="Maskot Pohon Habitree"
                             class="w-60 h-60 mx-auto rounded-2xl object-cover">
                        <div class="mt-4 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white border border-[#E5DDD0] text-xs font-semibold text-[#15803D]">
                            <span>Pohonmu ikut segar setiap kali kamu check-in hari ini</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 Focus Topics -->
    <section class="py-12 border-t border-[#E5DDD0] bg-white/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="font-bold text-2xl sm:text-3xl text-[#1C1917]">3 Fokus Kebiasaan Utama</h2>
                <p class="text-sm text-[#57534E] mt-2">Setiap topik punya 7 langkah terstruktur dari kebiasaan dasar hingga Langkah Puncak.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white border border-[#E5DDD0] rounded-2xl p-6">
                    <div class="w-11 h-11 rounded-xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center mb-4">
                        <i data-lucide="wallet" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xs font-semibold text-[#B45309]">Pengelola Keuangan</span>
                    <h3 class="font-bold text-lg text-[#1C1917] mt-1">Literasi Keuangan</h3>
                    <p class="text-sm text-[#57534E] mt-2">Audit pengeluaran, anggaran 50/30/20, pangkas jajan impulsif, hingga rencana keuangan 1 tahun.</p>
                </div>

                <div class="bg-white border border-[#E5DDD0] rounded-2xl p-6">
                    <div class="w-11 h-11 rounded-xl bg-[#E0F2FE] text-[#0369A1] flex items-center justify-center mb-4">
                        <i data-lucide="moon-star" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xs font-semibold text-[#0369A1]">Penjaga Pola Tidur &amp; Energi</span>
                    <h3 class="font-bold text-lg text-[#1C1917] mt-1">Gaya Hidup Sehat &amp; Fokus</h3>
                    <p class="text-sm text-[#57534E] mt-2">Tidur teratur sebelum 23:30, cukup minum air putih, detoks layar, dan ritme kerja fokus.</p>
                </div>

                <div class="bg-white border border-[#E5DDD0] rounded-2xl p-6">
                    <div class="w-11 h-11 rounded-xl bg-[#DCFCE7] text-[#15803D] flex items-center justify-center mb-4">
                        <i data-lucide="leaf" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xs font-semibold text-[#15803D]">Penggerak Aksi Hijau</span>
                    <h3 class="font-bold text-lg text-[#1C1917] mt-1">Aksi Hijau &amp; Sosial</h3>
                    <p class="text-sm text-[#57534E] mt-2">Bawa tumbler &amp; tas belanja, kurangi plastik sekali pakai, habiskan makanan, dan ajak teman.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-[#E5DDD0] py-8 text-center text-xs text-[#57534E]">
        Habitree &mdash; Jurnal Kebiasaan Harian &bull; Dibuat untuk konsistensi nyata sehari-hari.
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
