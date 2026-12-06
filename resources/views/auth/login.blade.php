<x-guest-layout>
    @section('title', 'Masuk — Habitree')

    <div class="mb-6 text-center">
        <div class="w-20 h-20 mx-auto mb-3 rounded-2xl bg-[#ECFDF5] border border-[#E5DDD0] overflow-hidden">
            <img src="{{ asset('images/mascot/habitree-happy.jpg') }}" alt="Maskot Habitree" class="w-full h-full object-cover">
        </div>
        <h1 class="font-bold text-2xl text-[#1C1917]">Masuk ke Habitree</h1>
        <p class="text-sm text-[#57534E] mt-1">Lanjutkan check-in harian dan jalur tumbuhmu.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ email: '{{ old('email') }}', password: '' }" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-[#1C1917] mb-1.5">Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   x-model="email"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="nama@habitree.test"
                   class="w-full rounded-xl bg-[#FAF6EE]/60 border border-[#E5DDD0] focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/20 text-[#1C1917] px-4 py-2.5 text-sm outline-none transition" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-[#1C1917] mb-1.5">Password</label>
            <input id="password"
                   type="password"
                   name="password"
                   x-model="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl bg-[#FAF6EE]/60 border border-[#E5DDD0] focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/20 text-[#1C1917] px-4 py-2.5 text-sm outline-none transition" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between text-sm">
            <label for="remember_me" class="inline-flex items-center gap-2 text-[#57534E] cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-[#E5DDD0] text-[#15803D] focus:ring-[#15803D]">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-bold text-sm shadow-xs transition cursor-pointer">
            Masuk ke Jurnal
        </button>

        <!-- Quick Demo Helper -->
        <div class="mt-5 pt-5 border-t border-[#E5DDD0]">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#57534E] mb-2.5">Akun Demo Siap Pakai (Password: password)</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <button type="button"
                        @click="email = 'pemula@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] hover:border-[#15803D] text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-[#15803D]">Akun Pemula</div>
                    <div class="text-[11px] text-[#57534E] truncate">pemula@habitree.test</div>
                </button>
                <button type="button"
                        @click="email = 'sedang@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] hover:border-[#15803D] text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-[#15803D]">Akun Menengah</div>
                    <div class="text-[11px] text-[#57534E] truncate">sedang@habitree.test</div>
                </button>
                <button type="button"
                        @click="email = 'senior@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] hover:border-[#C2410C] text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-[#C2410C]">Akun Senior</div>
                    <div class="text-[11px] text-[#57534E] truncate">senior@habitree.test</div>
                </button>
                <button type="button"
                        @click="email = 'bossready@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] hover:border-[#C2410C] text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-[#C2410C]">Siap Langkah Puncak</div>
                    <div class="text-[11px] text-[#57534E] truncate">bossready@habitree.test</div>
                </button>
                <button type="button"
                        @click="email = 'mentor1@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] hover:border-[#15803D] text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-[#1C1917]">Tamat 7/7 (1)</div>
                    <div class="text-[11px] text-[#57534E] truncate">mentor1@habitree.test</div>
                </button>
                <button type="button"
                        @click="email = 'mentor2@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] hover:border-[#15803D] text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-[#1C1917]">Tamat 7/7 (2)</div>
                    <div class="text-[11px] text-[#57534E] truncate">mentor2@habitree.test</div>
                </button>
            </div>
        </div>
    </form>

    <p class="mt-6 text-center text-sm text-[#57534E]">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-[#15803D] hover:underline font-semibold">Daftar sekarang</a>
    </p>
</x-guest-layout>
