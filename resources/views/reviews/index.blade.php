@extends('layouts.app')

@section('title', 'Guild Hall (Peer-Review) — Habitree')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6"
     x-data="{ zoomImage: null }"
     @keydown.escape.window="zoomImage = null">

    <!-- Guild Hall Header & Reviewer Incentive Stats -->
    <div class="bg-slate-900/70 backdrop-blur-md border border-white/[0.08] rounded-2xl p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-xs font-bold text-amber-400 mb-2">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                <span>Guild Hall &bull; Validasi Komunitas</span>
            </div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-white tracking-tight">Validasi Bukti Praktik Komunitas</h1>
            <p class="text-sm text-slate-400 mt-1.5 max-w-2xl leading-relaxed">
                Tinjau bukti praktik nyata peserta lain secara objektif dan konstruktif. Kamu hanya menilai misi yang sudah kamu kuasai sendiri—setiap review memberimu <strong class="text-amber-400">+15 XP Kontribusi</strong>, dan konsensus 2 Approve meluluskan progres mereka.
            </p>
        </div>

        <div class="grid grid-cols-3 gap-3 shrink-0">
            <div class="bg-[#0B1120]/80 border border-white/[0.06] rounded-xl px-4 py-3 text-center">
                <div class="font-display font-bold text-xl text-cyan-400">{{ $masteredCount }}</div>
                <div class="text-[11px] text-slate-400">Misi Dikuasai</div>
            </div>
            <div class="bg-[#0B1120]/80 border border-white/[0.06] rounded-xl px-4 py-3 text-center">
                <div class="font-display font-bold text-xl text-emerald-400">{{ $reviewsCount }}</div>
                <div class="text-[11px] text-slate-400">Review Kamu</div>
            </div>
            <div class="bg-[#0B1120]/80 border border-white/[0.06] rounded-xl px-4 py-3 text-center">
                <div class="font-display font-bold text-xl text-amber-400">+{{ $reviewXpEarned }}</div>
                <div class="text-[11px] text-slate-400">XP Kontribusi</div>
            </div>
        </div>
    </div>

    <!-- Smart Queue List -->
    @if($queue->isEmpty())
        <div class="bg-slate-900/70 backdrop-blur-md border border-white/[0.08] rounded-2xl p-10 text-center space-y-3">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-950/80 border border-white/[0.06] flex items-center justify-center text-slate-400">
                <i data-lucide="inbox" class="w-7 h-7"></i>
            </div>
            @if($masteredCount === 0)
                <h2 class="font-display font-bold text-xl text-white">Belum Ada Misi yang Bisa Kamu Review</h2>
                <p class="text-sm text-slate-400 max-w-md mx-auto">
                    Selesaikan minimal 1 misi di Skill Tree terlebih dahulu agar kamu berhak memvalidasi bukti peserta lain untuk node yang sama.
                </p>
            @else
                <h2 class="font-display font-bold text-xl text-white">Antrean Guild Hall Sedang Bersih!</h2>
                <p class="text-sm text-slate-400 max-w-md mx-auto">
                    Semua bukti misi milik peserta lain untuk {{ $masteredCount }} node yang kamu kuasai sudah selesai kamu tinjau atau belum ada kiriman baru.
                </p>
            @endif
            <div class="pt-2">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-display font-bold text-sm transition">
                    <i data-lucide="git-fork" class="w-4 h-4"></i>
                    <span>Kembali ke Skill Tree</span>
                </a>
            </div>
        </div>
    @else
        <div class="space-y-6">
            @foreach($queue as $submission)
                @php
                    $tree = $submission->node->skillTree;
                    $approveCount = $submission->peerReviews->where('decision', 'approve')->count();
                    $rejectCount = $submission->peerReviews->where('decision', 'reject')->count();
                    $badgeColor = match($tree->accent_color) {
                        'amber' => 'text-amber-400 bg-amber-400/10 border-amber-400/30',
                        'cyan' => 'text-cyan-400 bg-cyan-400/10 border-cyan-400/30',
                        'emerald' => 'text-emerald-400 bg-emerald-400/10 border-emerald-400/30',
                        default => 'text-cyan-400 bg-cyan-400/10 border-cyan-400/30',
                    };
                @endphp
                <div class="bg-slate-900/70 backdrop-blur-md border border-white/[0.08] rounded-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                    <!-- Kolom Kiri (Bukti Peserta) -->
                    <div class="lg:col-span-6 p-6 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-bold {{ $badgeColor }}">
                                    {{ $tree->title }} &bull; Node {{ $submission->node->node_number }}
                                </span>
                                <h2 class="font-display font-bold text-xl text-white mt-2">{{ $submission->node->title }}</h2>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-slate-950/80 border border-white/10 text-xs font-semibold text-amber-300 shrink-0">
                                {{ $approveCount }}/2 Approve
                            </span>
                        </div>

                        <!-- Submitter Info -->
                        <div class="flex items-center justify-between text-xs text-slate-400 pb-3 border-b border-white/[0.06]">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-slate-800 border border-white/10 text-slate-100 font-display font-bold flex items-center justify-center">
                                    {{ strtoupper(mb_substr($submission->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="text-slate-100 font-semibold">{{ $submission->user->name }}</span>
                                    <span class="text-slate-400 ml-1">&bull; Lv. {{ $submission->user->level }}</span>
                                </div>
                            </div>
                            <span>{{ $submission->created_at->diffForHumans() }}</span>
                        </div>

                        <!-- Quest Criteria Reference -->
                        <div class="p-3 rounded-xl bg-slate-950/60 border border-white/[0.06] text-xs text-slate-400 leading-relaxed">
                            <span class="font-semibold text-slate-200">Syarat Misi:</span> {{ $submission->node->quest_prompt }}
                        </div>

                        <!-- Proof Image (Aspect Video, Click to Zoom) -->
                        @if($submission->proof_image_path)
                            <div class="relative group">
                                <button type="button"
                                        @click="zoomImage = '{{ asset('storage/' . $submission->proof_image_path) }}'"
                                        aria-label="Perbesar foto bukti misi"
                                        class="w-full relative overflow-hidden rounded-xl border border-white/[0.08] hover:border-cyan-400/50 transition cursor-zoom-in block">
                                    <img src="{{ asset('storage/' . $submission->proof_image_path) }}"
                                         alt="Bukti misi {{ $submission->node->title }}"
                                         class="w-full aspect-video object-cover rounded-xl">
                                    <span class="absolute bottom-2.5 right-2.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-950/85 border border-white/10 text-[11px] font-semibold text-slate-200 backdrop-blur-sm">
                                        <i data-lucide="zoom-in" class="w-3.5 h-3.5 text-cyan-400"></i>
                                        <span>Perbesar Foto</span>
                                    </span>
                                </button>
                            </div>
                        @endif

                        <!-- Kutipan Cerita Bukti -->
                        @if($submission->proof_text)
                            <blockquote class="p-4 rounded-xl bg-slate-950/70 border border-white/[0.06] text-sm text-slate-200 whitespace-pre-line leading-relaxed italic">
                                "{{ $submission->proof_text }}"
                            </blockquote>
                        @endif
                    </div>

                    <!-- Kolom Kanan (Panel Penilaian) -->
                    <div class="lg:col-span-6 p-6 bg-slate-950/35 border-t lg:border-t-0 lg:border-l border-white/[0.08] flex flex-col justify-between gap-5">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Panel Penilaian</span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-400/10 border border-amber-400/30 font-display text-xs font-bold text-amber-300">
                                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                    <span>+15 XP Kontribusi</span>
                                </span>
                            </div>

                            @if($submission->peerReviews->isNotEmpty())
                                <div class="text-xs text-slate-400 space-y-1.5">
                                    <div class="font-semibold text-slate-300">Review sebelumnya ({{ $approveCount }} Approve, {{ $rejectCount }} Revisi):</div>
                                    @foreach($submission->peerReviews as $existingReview)
                                        <div class="px-3 py-2.5 rounded-xl bg-slate-950/80 border border-white/[0.06]">
                                            <span class="{{ $existingReview->decision === 'approve' ? 'text-emerald-400' : 'text-rose-400' }} font-bold uppercase">{{ $existingReview->decision }}</span>:
                                            <span class="text-slate-300">{{ $existingReview->feedback }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="p-3.5 rounded-xl bg-slate-950/60 border border-white/[0.06] text-xs text-slate-400 leading-relaxed">
                                    Pastikan bukti sesuai dengan syarat misi sebelum menyetujui atau meminta revisi.
                                </div>
                            @endif
                        </div>

                        <form method="POST"
                              action="{{ route('reviews.store', $submission->id) }}"
                              x-data="{ submitting: false, chosenDecision: '' }"
                              @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
                              class="space-y-4">
                            @csrf
                            <input type="hidden" name="decision" :value="chosenDecision">
                            <div>
                                <label for="feedback-{{ $submission->id }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                    Komentar Masukan Wajib
                                </label>
                                <textarea id="feedback-{{ $submission->id }}"
                                          name="feedback"
                                          rows="4"
                                          required
                                          minlength="5"
                                          placeholder="Berikan apresiasi atau catatan perbaikan secara objektif dan konstruktif (min. 5 karakter)..."
                                          class="w-full bg-slate-950/80 border border-slate-800 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 rounded-xl text-slate-100 px-3.5 py-2.5 text-sm outline-none placeholder:text-slate-600"></textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <button type="submit"
                                        @click="chosenDecision = 'reject'"
                                        :disabled="submitting"
                                        class="py-3 px-4 rounded-xl bg-rose-500/10 text-rose-400 border border-rose-500/30 hover:bg-rose-500 hover:text-white font-display font-semibold text-sm transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span x-text="submitting && chosenDecision === 'reject' ? 'Mengirim...' : 'Minta Revisi'"></span>
                                </button>
                                <button type="submit"
                                        @click="chosenDecision = 'approve'"
                                        :disabled="submitting"
                                        class="py-3 px-4 rounded-xl bg-emerald-500 text-slate-950 font-semibold hover:bg-emerald-400 font-display text-sm shadow-[0_0_20px_-5px_rgba(16,185,129,0.5)] transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span x-text="submitting && chosenDecision === 'approve' ? 'Mengirim...' : 'Setujui Misi'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Modal Preview Gambar Ukuran Penuh -->
    <div x-show="zoomImage !== null"
         x-transition.opacity.duration.150ms
         style="display: none;"
         @click="zoomImage = null"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-sm"
         role="dialog"
         aria-modal="true">
        <div @click.stop class="relative max-w-4xl w-full flex flex-col items-center">
            <button type="button"
                    @click="zoomImage = null"
                    aria-label="Tutup preview gambar"
                    class="self-end mb-3 px-3.5 py-1.5 rounded-xl bg-slate-900 border border-white/10 text-xs font-semibold text-slate-200 hover:text-white cursor-pointer">
                Tutup (Esc)
            </button>
            <img :src="zoomImage" alt="Preview foto bukti misi ukuran penuh" class="max-h-[82vh] w-auto rounded-2xl border border-white/10 shadow-2xl object-contain">
        </div>
    </div>
</div>
@endsection
