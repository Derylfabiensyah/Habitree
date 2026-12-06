<x-app-layout>
    @section('title', 'Pengaturan Akun — Habitree')

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="font-bold text-2xl text-[#1C1917]">Pengaturan Akun</h1>
                <p class="text-xs text-[#57534E] mt-1">Perbarui nama, email, atau kata sandi akun Habitree kamu.</p>
            </div>
            <a href="{{ route('profile.rpg') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-[#E5DDD0] text-xs font-semibold text-[#57534E] hover:text-[#1C1917] transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Jurnal</span>
            </a>
        </div>

        <div class="p-6 bg-white border border-[#E5DDD0] rounded-2xl shadow-xs">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-6 bg-white border border-[#E5DDD0] rounded-2xl shadow-xs">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-6 bg-white border border-[#E5DDD0] rounded-2xl shadow-xs">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
