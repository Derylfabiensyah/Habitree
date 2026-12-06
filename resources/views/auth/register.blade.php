<x-guest-layout>
    @section('title', 'Daftar — Habitree')

    <div class="mb-6 text-center">
        <div class="w-20 h-20 mx-auto mb-3 rounded-2xl bg-[#ECFDF5] border border-[#E5DDD0] overflow-hidden">
            <img src="{{ asset('images/mascot/habitree-happy.jpg') }}" alt="Maskot Habitree" class="w-full h-full object-cover">
        </div>
        <h1 class="font-bold text-2xl text-[#1C1917]">Buat Akun Habitree</h1>
        <p class="text-sm text-[#57534E] mt-1">Mulai bangun kebiasaan baik harianmu bersama Habitree.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-semibold text-[#1C1917] mb-1.5">Nama Lengkap</label>
            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Contoh: Arya Pratama"
                   class="w-full rounded-xl bg-[#FAF6EE]/60 border border-[#E5DDD0] focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/20 text-[#1C1917] px-4 py-2.5 text-sm outline-none transition" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-[#1C1917] mb-1.5">Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl bg-[#FAF6EE]/60 border border-[#E5DDD0] focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/20 text-[#1C1917] px-4 py-2.5 text-sm outline-none transition" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-[#1C1917] mb-1.5">Password</label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="w-full rounded-xl bg-[#FAF6EE]/60 border border-[#E5DDD0] focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/20 text-[#1C1917] px-4 py-2.5 text-sm outline-none transition" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-[#1C1917] mb-1.5">Konfirmasi Password</label>
            <input id="password_confirmation"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="Ulangi password"
                   class="w-full rounded-xl bg-[#FAF6EE]/60 border border-[#E5DDD0] focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/20 text-[#1C1917] px-4 py-2.5 text-sm outline-none transition" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <button type="submit"
                class="w-full py-3 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-bold text-sm shadow-xs transition cursor-pointer">
            Daftar &amp; Pilih Fokus Awal
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-[#57534E]">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-[#15803D] hover:underline font-semibold">Masuk di sini</a>
    </p>
</x-guest-layout>
