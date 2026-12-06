@extends('layouts.app')

@section('title', 'Lingkar Apresiasi — Habitree')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold text-[#C2410C] uppercase tracking-wider">Komunitas Non-Blocking</span>
            <h1 class="font-bold text-2xl sm:text-3xl text-[#1C1917] mt-1">Lingkar Apresiasi</h1>
            <p class="text-sm text-[#57534E] mt-1">
                Rayakan langkah kecil anggota lain. Setiap pesan semangat memberi <strong class="text-[#15803D]">+5 Poin Apresiasi</strong> untukmu.
            </p>
        </div>

        <div class="inline-flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-white border border-[#E5DDD0] self-start md:self-auto shrink-0">
            <div class="w-9 h-9 rounded-xl bg-[#C2410C]/10 text-[#C2410C] flex items-center justify-center">
                <i data-lucide="heart-handshake" class="w-5 h-5"></i>
            </div>
            <div>
                <div class="text-xs font-bold text-[#1C1917]">{{ $reviewsCount }} Apresiasi Diberikan</div>
                <div class="text-[11px] font-semibold text-[#15803D]">+{{ number_format($reviewXpEarned) }} Poin Apresiasi</div>
            </div>
        </div>
    </div>

    <!-- Topic Filter Pills -->
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('reviews.index') }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold border transition {{ empty($activeTopic) ? 'bg-[#15803D] text-white border-[#15803D]' : 'bg-white text-[#57534E] border-[#E5DDD0] hover:text-[#1C1917]' }}">
            Semua Topik
        </a>
        @foreach($skillTrees as $tree)
            <a href="{{ route('reviews.index', ['topic' => $tree->slug]) }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold border transition {{ $activeTopic === $tree->slug ? 'bg-[#15803D] text-white border-[#15803D]' : 'bg-white text-[#57534E] border-[#E5DDD0] hover:text-[#1C1917]' }}">
                {{ $tree->title }}
            </a>
        @endforeach
    </div>

    <!-- Feed Cards -->
    @if($queue->isEmpty())
        <div class="bg-white border border-[#E5DDD0] rounded-2xl p-10 text-center">
            <div class="w-20 h-20 mx-auto rounded-2xl bg-[#ECFDF5] border border-[#E5DDD0] overflow-hidden mb-4">
                <img src="{{ asset('images/mascot/habitree-happy.jpg') }}" alt="Maskot Habitree" class="w-full h-full object-cover">
            </div>
            <h2 class="font-bold text-lg text-[#1C1917]">Semua refleksi sudah kamu apresiasi!</h2>
            <p class="text-sm text-[#57534E] mt-1 max-w-md mx-auto">
                Terima kasih sudah menyebarkan energi positif. Kembali lagi nanti atau lanjutkan langkah di Jalur Tumbuhmu.
            </p>
            <a href="{{ route('skill-trees.show') }}"
               class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs font-bold transition">
                <span>Buka Jalur Tumbuh</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($queue as $submission)
                <div class="bg-white border border-[#E5DDD0] rounded-2xl p-5 flex flex-col justify-between">
                    <div>
                        <!-- Member & Topic Header -->
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-full bg-[#DCFCE7] text-[#15803D] font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(mb_substr($submission->user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-[#1C1917] truncate">{{ $submission->user->name }}</div>
                                    <div class="text-[11px] text-[#57534E]">{{ $submission->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-[#F4EFE6] text-[#57534E] text-[11px] font-semibold shrink-0">
                                {{ $submission->node->skillTree->title }}
                            </span>
                        </div>

                        <!-- Step Title & Reflection -->
                        <div class="mt-4 p-4 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0]">
                            <div class="text-xs font-bold text-[#15803D]">
                                Langkah {{ $submission->node->node_number }} &bull; {{ $submission->node->title }}
                            </div>
                            @if($submission->proof_text)
                                <p class="text-sm text-[#1C1917] mt-1.5 leading-relaxed">{{ $submission->proof_text }}</p>
                            @endif
                            @if($submission->proof_image_path)
                                <img src="{{ asset('storage/' . $submission->proof_image_path) }}"
                                     alt="Foto refleksi {{ $submission->user->name }}"
                                     class="mt-3 w-full max-h-52 object-cover rounded-xl border border-[#E5DDD0]">
                            @endif
                        </div>

                        @if($submission->peerReviews->isNotEmpty())
                            <div class="mt-3 text-xs text-[#57534E]">
                                <span class="font-semibold text-[#1C1917]">{{ $submission->peerReviews->count() }} dukungan</span> sudah diberikan oleh anggota lain.
                            </div>
                        @endif
                    </div>

                    <!-- Appreciation Form (No Reject button) -->
                    <form method="POST"
                          action="{{ route('reviews.store', $submission) }}"
                          x-data="{ message: '', submitting: false }"
                          @submit="submitting = true"
                          class="mt-4 pt-4 border-t border-[#E5DDD0] space-y-2.5">
                        @csrf
                        <input type="hidden" name="decision" value="approve">

                        <!-- Quick-fill encouragement chips -->
                        <div class="flex flex-wrap gap-1.5">
                            @foreach(['Keren, lanjutkan!', 'Inspiratif banget!', 'Semangat jaga konsistensi!'] as $chip)
                                <button type="button"
                                        @click="message = '{{ $chip }}'"
                                        class="px-2.5 py-1 rounded-lg bg-[#F4EFE6] hover:bg-[#DCFCE7] text-[11px] font-semibold text-[#57534E] hover:text-[#15803D] transition cursor-pointer">
                                    {{ $chip }}
                                </button>
                            @endforeach
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2">
                            <input type="text"
                                   name="feedback"
                                   x-model="message"
                                   required
                                   minlength="3"
                                   maxlength="500"
                                   placeholder="Tulis pesan semangat singkat..."
                                   class="flex-1 rounded-xl bg-[#FAF6EE]/70 border border-[#E5DDD0] focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/20 text-xs text-[#1C1917] px-3 py-2.5 outline-none transition">
                            <button type="submit"
                                    :disabled="submitting"
                                    class="px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs font-bold transition cursor-pointer shrink-0 disabled:opacity-60">
                                <span x-text="submitting ? 'Mengirim...' : 'Beri Apresiasi (+5)'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
