@extends('layouts.app')

@section('title', 'Jalur Tumbuh: ' . $activeTree->title . ' — Habitree')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6"
     x-data="{
        activeNode: null,
        openDrawer(nodeData) {
            this.activeNode = nodeData;
            this.$nextTick(() => {
                if (window.lucide) window.lucide.createIcons();
            });
        },
        closeDrawer() {
            this.activeNode = null;
        }
     }"
     @keydown.escape.window="closeDrawer()">

    <!-- Header & Topic Selector -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-bold text-[#15803D] uppercase tracking-wider">Jalur Tumbuh 7 Langkah</span>
            <h1 class="font-bold text-2xl sm:text-3xl text-[#1C1917] mt-1">{{ $activeTree->title }}</h1>
            <p class="text-sm text-[#57534E] mt-1 max-w-2xl">{{ $activeTree->description }}</p>
        </div>

        @php
            $doneCount = $nodes->where('user_status', 'APPROVED')->count();
        @endphp
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white border border-[#E5DDD0] shrink-0 self-start md:self-auto">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#15803D]"></i>
            <span class="text-sm font-bold text-[#1C1917]">{{ $doneCount }}/7 Langkah Selesai</span>
        </div>
    </div>

    <!-- 3 Topic Tabs -->
    <div class="flex flex-wrap gap-2">
        @foreach($skillTrees as $tree)
            @php
                $isActive = $tree->id === $activeTree->id;
                $progress = $treeProgress[$tree->id] ?? 0;
            @endphp
            <a href="{{ route('skill-trees.show', $tree) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold border transition {{ $isActive ? 'bg-[#15803D] text-white border-[#15803D]' : 'bg-white text-[#57534E] border-[#E5DDD0] hover:border-[#15803D]/40 hover:text-[#1C1917]' }}">
                <span>{{ $tree->title }}</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $isActive ? 'bg-white/20 text-white' : 'bg-[#F4EFE6] text-[#57534E]' }}">
                    {{ $progress }}/7
                </span>
            </a>
        @endforeach
    </div>

    <!-- Mastery Celebration Banner -->
    @if($isTreeMastered)
        <div class="bg-[#DCFCE7] border border-[#15803D]/30 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-4">
                <img src="{{ asset('images/mascot/habitree-happy.jpg') }}"
                     alt="Habitree Selamat"
                     class="w-16 h-16 rounded-2xl object-cover border border-[#15803D]/20 shrink-0">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-[#15803D]">Topik Tuntas 7/7</div>
                    <h2 class="font-bold text-lg text-[#14532D] mt-0.5">Selamat! Kamu menuntaskan jalur {{ $activeTree->title }}</h2>
                    <p class="text-xs text-[#14532D]/80 mt-1">Sertifikat Digital Habitree kamu sudah terbuka dan bisa diunduh atau dicetak kapan saja.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 shrink-0">
                <a href="{{ route('profile.certificate', $activeTree) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs font-bold transition">
                    <i data-lucide="award" class="w-4 h-4"></i>
                    <span>Lihat Sertifikat</span>
                </a>
                @if($nextIncompleteTree)
                    <a href="{{ route('skill-trees.show', $nextIncompleteTree) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E5DDD0] text-[#1C1917] text-xs font-bold hover:bg-[#FAF6EE] transition">
                        <span>Lanjut: {{ $nextIncompleteTree->title }}</span>
                    </a>
                @endif
            </div>
        </div>
    @endif

    <!-- 7-Step Growth Path Cards -->
    <div class="space-y-3.5">
        @foreach($nodes as $node)
            @php
                $status = $node->user_status;
                $isApproved = $status === 'APPROVED';
                $isUnlocked = $status === 'UNLOCKED' || $status === 'REJECTED';
                $isLocked = $status === 'LOCKED';
                $isCapstone = (int) $node->node_number === 7;
                $missingTitles = $node->missing_prerequisites->pluck('title')->implode(', ');

                $nodePayload = [
                    'id' => $node->id,
                    'number' => $node->node_number,
                    'title' => $node->title,
                    'description' => $node->description,
                    'xp' => $node->xp_reward,
                    'is_capstone' => $isCapstone,
                    'status' => $status,
                    'missing_prereqs' => $missingTitles,
                    'submit_url' => route('submissions.store', $node),
                    'latest_proof_text' => $node->latest_submission?->proof_text,
                    'latest_proof_image' => $node->latest_submission?->proof_image_path ? asset('storage/' . $node->latest_submission->proof_image_path) : null,
                ];
            @endphp

            <div class="rounded-2xl border p-5 transition {{ $isApproved ? 'bg-[#DCFCE7]/45 border-[#15803D]/30' : ($isUnlocked ? 'bg-white border-[#15803D] shadow-xs' : 'bg-[#F4EFE6]/70 border-[#E5DDD0] opacity-80') }}">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <!-- Step Number Badge -->
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center font-bold text-sm shrink-0 {{ $isApproved ? 'bg-[#15803D] text-white' : ($isUnlocked ? 'bg-[#DCFCE7] text-[#15803D] border border-[#15803D]/30' : 'bg-white text-[#57534E] border border-[#E5DDD0]') }}">
                            @if($isApproved)
                                <i data-lucide="check" class="w-5 h-5"></i>
                            @elseif($isLocked)
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            @else
                                {{ $node->node_number }}
                            @endif
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold {{ $isApproved ? 'text-[#15803D]' : ($isCapstone ? 'text-[#C2410C]' : 'text-[#57534E]') }}">
                                    {{ $isCapstone ? 'Langkah Puncak (Capstone)' : "Langkah {$node->node_number}" }}
                                </span>
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $isApproved ? 'bg-[#DCFCE7] text-[#15803D]' : 'bg-[#FAF6EE] text-[#57534E] border border-[#E5DDD0]' }}">
                                    +{{ $node->xp_reward }} Poin Tumbuh
                                </span>
                            </div>
                            <h3 class="font-bold text-base sm:text-lg text-[#1C1917] mt-1">{{ $node->title }}</h3>
                            <p class="text-xs sm:text-sm text-[#57534E] mt-1 leading-relaxed">{{ $node->description }}</p>

                            @if($isLocked && $missingTitles !== '')
                                <p class="text-xs text-[#C2410C] font-medium mt-2">
                                    Selesaikan dulu: {{ $missingTitles }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="shrink-0 flex sm:justify-end">
                        @if($isApproved)
                            <button type="button"
                                    @click='openDrawer(@json($nodePayload))'
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-[#15803D]/30 text-[#15803D] text-xs font-bold hover:bg-[#DCFCE7]/40 transition cursor-pointer">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                <span>Lihat Refleksi</span>
                            </button>
                        @elseif($isUnlocked)
                            <button type="button"
                                    @click='openDrawer(@json($nodePayload))'
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                <i data-lucide="pen-line" class="w-4 h-4"></i>
                                <span>Catat &amp; Selesaikan</span>
                            </button>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/70 border border-[#E5DDD0] text-[#57534E] text-xs font-semibold">
                                <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                <span>Terkunci</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Responsive Bottom Sheet (Mobile C4.1) / Modal (Desktop C4) -->
    <div x-show="activeNode !== null"
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-end md:items-center justify-center bg-black/40 backdrop-blur-xs p-0 md:p-4"
         style="display: none;">
        <div @click.outside="closeDrawer()"
             x-show="activeNode !== null"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="translate-y-8 opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             class="w-full md:max-w-lg bg-white border border-[#E5DDD0] rounded-t-3xl md:rounded-2xl p-6 max-h-[90vh] overflow-y-auto shadow-xl">
            <template x-if="activeNode !== null">
                <div>
                    <!-- Mobile Drag Handle -->
                    <div class="w-10 h-1 bg-[#E5DDD0] rounded-full mx-auto mb-4 md:hidden"></div>

                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-xs font-bold text-[#15803D]"
                                  x-text="activeNode.is_capstone ? 'Langkah Puncak (Capstone)' : `Langkah ${activeNode.number} dari 7`"></span>
                            <h3 class="font-bold text-xl text-[#1C1917] mt-0.5" x-text="activeNode.title"></h3>
                        </div>
                        <button type="button"
                                @click="closeDrawer()"
                                class="p-2 rounded-xl bg-[#F4EFE6] text-[#57534E] hover:text-[#1C1917] cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <p class="text-sm text-[#57534E] mt-2 leading-relaxed" x-text="activeNode.description"></p>

                    <!-- Already Approved View -->
                    <template x-if="activeNode.status === 'APPROVED'">
                        <div class="mt-5 p-4 rounded-xl bg-[#DCFCE7]/50 border border-[#15803D]/25 space-y-3">
                            <div class="text-xs font-bold text-[#15803D]">✓ Langkah ini sudah selesai (+<span x-text="activeNode.xp"></span> Poin)</div>
                            <template x-if="activeNode.latest_proof_text">
                                <p class="text-sm text-[#1C1917]" x-text="activeNode.latest_proof_text"></p>
                            </template>
                            <template x-if="activeNode.latest_proof_image">
                                <img :src="activeNode.latest_proof_image" alt="Bukti langkah" class="w-full max-h-56 object-cover rounded-xl border border-[#E5DDD0]">
                            </template>
                        </div>
                    </template>

                    <!-- Submission Form (Instant Solo Completion) -->
                    <template x-if="activeNode.status === 'UNLOCKED' || activeNode.status === 'REJECTED'">
                        <form method="POST"
                              :action="activeNode.submit_url"
                              enctype="multipart/form-data"
                              x-data="{ submitting: false }"
                              @submit="submitting = true"
                              class="mt-5 space-y-4">
                            @csrf

                            <div>
                                <label for="drawer_proof_text" class="block text-xs font-bold text-[#1C1917] mb-1.5">
                                    Catatan Refleksi (minimal 10 karakter)
                                </label>
                                <textarea id="drawer_proof_text"
                                          name="proof_text"
                                          rows="3"
                                          placeholder="Ceritakan apa yang sudah kamu praktikkan di langkah ini..."
                                          class="w-full rounded-xl bg-[#FAF6EE]/60 border border-[#E5DDD0] focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/20 text-sm text-[#1C1917] p-3 outline-none transition"></textarea>
                            </div>

                            <div>
                                <label for="drawer_proof_image" class="block text-xs font-bold text-[#1C1917] mb-1.5">
                                    Foto Pendukung (opsional, maks 2MB)
                                </label>
                                <input id="drawer_proof_image"
                                       type="file"
                                       name="proof_image"
                                       accept="image/jpeg,image/png,image/webp"
                                       class="w-full text-xs text-[#57534E] file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#F4EFE6] file:text-[#1C1917] hover:file:bg-[#E5DDD0]">
                            </div>

                            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] cursor-pointer">
                                <input type="checkbox"
                                       name="shared_to_circle"
                                       value="1"
                                       checked
                                       class="rounded border-[#E5DDD0] text-[#15803D] focus:ring-[#15803D]">
                                <span class="text-xs text-[#57534E]">Bagikan refleksi ini ke <strong class="text-[#1C1917]">Lingkar Apresiasi</strong> agar anggota lain bisa memberi semangat</span>
                            </label>

                            <button type="submit"
                                    :disabled="submitting"
                                    class="w-full py-3 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-bold text-sm transition cursor-pointer disabled:opacity-60">
                                <span x-text="submitting ? 'Menyimpan...' : `Tandai Selesai (+${activeNode.xp} Poin)`"></span>
                            </button>
                        </form>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection
