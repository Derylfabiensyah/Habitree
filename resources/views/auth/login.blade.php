<x-guest-layout>
    @section('title', 'Masuk — Habitree')

    <div class="mb-6 text-center">
        <h1 class="font-display font-bold text-2xl text-slate-50">Masuk ke Habitree</h1>
        <p class="text-sm text-slate-400 mt-1">Lanjutkan progres Skill Tree dan bantu review di Guild Hall.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ email: '{{ old('email') }}', password: '' }" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1.5">Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   x-model="email"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="nama@habitree.test"
                   class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 text-slate-100 px-4 py-2.5 text-sm outline-none transition" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-400" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
            <input id="password"
                   type="password"
                   name="password"
                   x-model="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 text-slate-100 px-4 py-2.5 text-sm outline-none transition" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-400" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between text-sm">
            <label for="remember_me" class="inline-flex items-center gap-2 text-slate-400 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="checkbox checkbox-xs checkbox-info border-slate-700">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-xl bg-gradient-to-r from-cyan-400 to-emerald-400 hover:opacity-95 text-slate-950 font-display font-bold text-sm shadow-lg shadow-cyan-500/20 transition cursor-pointer">
            Masuk ke Arena
        </button>

        <!-- Quick Demo Helper -->
        <div class="mt-5 pt-5 border-t border-slate-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Akun Demo Siap Pakai (Password: password)</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <button type="button"
                        @click="email = 'pemula@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 hover:border-cyan-400/60 text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-cyan-400">Akun Pemula</div>
                    <div class="text-[11px] text-slate-400 truncate">pemula@habitree.test</div>
                </button>
                <button type="button"
                        @click="email = 'sedang@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 hover:border-emerald-400/60 text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-emerald-400">Akun Menengah</div>
                    <div class="text-[11px] text-slate-400 truncate">sedang@habitree.test</div>
                </button>
                <button type="button"
                        @click="email = 'senior@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 hover:border-amber-400/60 text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-amber-400">Akun Senior</div>
                    <div class="text-[11px] text-slate-400 truncate">senior@habitree.test</div>
                </button>
                <button type="button"
                        @click="email = 'bossready@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 hover:border-rose-400/60 text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-rose-400">Siap Capstone (Node 7)</div>
                    <div class="text-[11px] text-slate-400 truncate">bossready@habitree.test</div>
                </button>
                <button type="button"
                        @click="email = 'mentor1@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 hover:border-violet-400/60 text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-violet-400">Mentor 1 (Tamat 7/7)</div>
                    <div class="text-[11px] text-slate-400 truncate">mentor1@habitree.test</div>
                </button>
                <button type="button"
                        @click="email = 'mentor2@habitree.test'; password = 'password'"
                        class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 hover:border-violet-400/60 text-left transition cursor-pointer">
                    <div class="text-xs font-bold text-violet-400">Mentor 2 (Tamat 7/7)</div>
                    <div class="text-[11px] text-slate-400 truncate">mentor2@habitree.test</div>
                </button>
            </div>
        </div>
    </form>

    <p class="mt-6 text-center text-sm text-slate-400">
        Belum punya karakter?
        <a href="{{ route('register') }}" class="text-cyan-400 hover:text-cyan-300 font-semibold">Daftar sekarang</a>
    </p>
</x-guest-layout>
