@extends('layouts.app')

@section('title', 'Sertifikat Digital — ' . $skillTree->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <!-- Action Bar (Hidden on Print) -->
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('profile.rpg') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#E5DDD0] text-xs font-semibold text-[#57534E] hover:text-[#1C1917] transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Jurnal</span>
        </a>

        <button type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    <!-- Certificate Paper -->
    <div class="bg-white border-2 border-[#15803D]/30 rounded-3xl p-8 sm:p-12 shadow-sm text-center relative overflow-hidden">
        <div class="flex items-center justify-center gap-3 mb-6">
            <img src="{{ asset('images/logo/habitree-mark.svg') }}" alt="Logo Habitree" class="w-10 h-10 rounded-xl border border-[#E5DDD0]">
            <span class="font-bold text-2xl tracking-tight text-[#1C1917]">Habi<span class="text-[#15803D]">tree</span></span>
        </div>

        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#DCFCE7] text-[#15803D] text-xs font-bold uppercase tracking-wider mb-4">
            Sertifikat Penyelesaian Jalur Tumbuh
        </div>

        <p class="text-sm text-[#57534E]">Diberikan dengan bangga kepada</p>
        <h1 class="font-bold text-3xl sm:text-4xl text-[#1C1917] mt-2">{{ $user->name }}</h1>
        <p class="text-xs font-semibold text-[#57534E] mt-1">{{ $user->focusLabel() }}</p>

        <p class="text-sm text-[#57534E] max-w-xl mx-auto mt-6 leading-relaxed">
            Atas konsistensi dan komitmennya menyelesaikan seluruh <strong>7 Langkah Praktik Nyata</strong> pada topik
        </p>

        <div class="mt-3 inline-block px-6 py-3 rounded-2xl bg-[#ECFDF5] border border-[#15803D]/25 font-bold text-xl text-[#15803D]">
            {{ $skillTree->title }}
        </div>

        <div class="mt-8 flex justify-center">
            <img src="{{ asset('images/mascot/habitree-happy.jpg') }}"
                 alt="Maskot Habitree"
                 class="w-24 h-24 rounded-2xl object-cover border border-[#E5DDD0]">
        </div>

        <div class="mt-8 pt-6 border-t border-[#E5DDD0] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#57534E]">
            <div>Tanggal Selesai: <strong class="text-[#1C1917]">{{ \Carbon\Carbon::parse($completedAt)->locale('id')->translatedFormat('d F Y') }}</strong></div>
            <div>Kode Sertifikat: <strong class="text-[#1C1917]">{{ $certificateCode }}</strong></div>
        </div>
    </div>
</div>
@endsection
