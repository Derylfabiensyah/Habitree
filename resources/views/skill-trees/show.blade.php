@extends('layouts.app')

@section('title', $activeTree->title . ' — Habitree')

@section('content')
@php
    // Token warna per Class (string literal penuh agar terdeteksi oleh Tailwind)
    $themes = [
        'amber' => [
            'text' => 'text-amber-400',
            'dot' => 'bg-amber-400',
            'bar' => 'bg-amber-400 shadow-[0_0_10px_rgba(251,191,36,0.6)]',
            'ring' => 'stroke-amber-400',
            'tabActive' => 'border-amber-500/50 bg-amber-500/5 shadow-[0_0_25px_-5px_rgba(245,158,11,0.25)]',
            'header' => 'from-amber-500/[0.12] via-slate-900/70 to-slate-900/40 border-amber-500/25',
            'chip' => 'bg-amber-500/10 border-amber-500/30 text-amber-300',
        ],
        'cyan' => [
            'text' => 'text-cyan-400',
            'dot' => 'bg-cyan-400',
            'bar' => 'bg-cyan-400 shadow-[0_0_10px_rgba(34,211,238,0.6)]',
            'ring' => 'stroke-cyan-400',
            'tabActive' => 'border-cyan-500/50 bg-cyan-500/5 shadow-[0_0_25px_-5px_rgba(6,182,212,0.25)]',
            'header' => 'from-cyan-500/[0.12] via-slate-900/70 to-slate-900/40 border-cyan-500/25',
            'chip' => 'bg-cyan-500/10 border-cyan-500/30 text-cyan-300',
        ],
        'emerald' => [
            'text' => 'text-emerald-400',
            'dot' => 'bg-emerald-400',
            'bar' => 'bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.6)]',
            'ring' => 'stroke-emerald-400',
            'tabActive' => 'border-emerald-500/50 bg-emerald-500/5 shadow-[0_0_25px_-5px_rgba(16,185,129,0.25)]',
            'header' => 'from-emerald-500/[0.12] via-slate-900/70 to-slate-900/40 border-emerald-500/25',
            'chip' => 'bg-emerald-500/10 border-emerald-500/30 text-emerald-300',
        ],
    ];

    $theme = $themes[$activeTree->accent_color] ?? $themes['cyan'];
    $accentText = $theme['text'];
    $activeDone = $treeProgress[$activeTree->id] ?? 0;

    $nodeIcons = [
        'literasi-keuangan' => [1 => 'wallet', 2 => 'pie-chart', 3 => 'scale', 4 => 'shield', 5 => 'ban', 6 => 'trending-up', 7 => 'crown'],
        'gaya-hidup-sehat' => [1 => 'moon', 2 => 'droplets', 3 => 'utensils', 4 => 'activity', 5 => 'smartphone', 6 => 'timer', 7 => 'crown'],
        'aksi-hijau-sosial' => [1 => 'search', 2 => 'shopping-bag', 3 => 'recycle', 4 => 'zap', 5 => 'leaf', 6 => 'heart-handshake', 7 => 'crown'],
    ];

    // Gaya visual kartu node per status
    $nodeCardStyles = [
        'LOCKED' => 'bg-slate-900/40 border border-slate-800/80 opacity-60 grayscale cursor-not-allowed',
        'UNLOCKED' => 'bg-slate-900/90 border-2 border-cyan-400/80 shadow-[0_0_30px_-5px_rgba(34,211,238,0.3)] cursor-pointer',
        'PENDING' => 'bg-amber-950/20 border-2 border-amber-400/80 shadow-[0_0_25px_-5px_rgba(251,191,36,0.25)] cursor-pointer',
        'REJECTED' => 'bg-rose-950/20 border-2 border-rose-500/80 cursor-pointer',
        'APPROVED' => 'bg-emerald-950/20 border-2 border-emerald-500/80 shadow-[0_0_25px_-5px_rgba(16,185,129,0.2)] cursor-pointer',
    ];

    $nodesByNum = $nodes->keyBy('node_number');

    // Koordinat pusat node pada kanvas SVG 1000 x 640
    $coords = [
        1 => ['x' => 500, 'y' => 70,  'left' => '50%', 'top' => '70px'],
        2 => ['x' => 300, 'y' => 230, 'left' => '30%', 'top' => '230px'],
        3 => ['x' => 700, 'y' => 230, 'left' => '70%', 'top' => '230px'],
        4 => ['x' => 170, 'y' => 405, 'left' => '17%', 'top' => '405px'],
        5 => ['x' => 500, 'y' => 405, 'left' => '50%', 'top' => '405px'],
        6 => ['x' => 830, 'y' => 405, 'left' => '83%', 'top' => '405px'],
        7 => ['x' => 500, 'y' => 570, 'left' => '50%', 'top' => '570px'],
    ];

    $edges = [[1, 2], [1, 3], [2, 4], [2, 5], [3, 5], [3, 6], [4, 7], [5, 7], [6, 7]];

    // Payload JSON untuk Alpine drawer
    $nodePayloads = $nodes->mapWithKeys(function ($node) {
        $submission = $node->latest_submission;
        $reviews = $submission
            ? $submission->peerReviews->map(fn ($r) => [
                'id' => $r->id,
                'decision' => $r->decision,
                'feedback' => $r->feedback,
                'reviewer_name' => $r->reviewer->name ?? 'Adventurer',
            ])->values()->all()
            : [];

        return [
            $node->id => [
                'id' => $node->id,
                'node_number' => $node->node_number,
                'title' => $node->title,
                'description' => $node->description,
                'quest_prompt' => $node->quest_prompt,
                'xp_reward' => $node->xp_reward,
                'user_status' => $node->user_status,
                'approve_count' => $node->approve_count,
                'reject_count' => $node->reject_count,
                'submit_url' => route('submissions.store', $node->id),
                'prerequisites' => $node->prerequisites->map(fn ($p) => [
                    'node_number' => $p->node_number,
                    'title' => $p->title,
                    'is_missing' => $node->missing_prerequisites->contains('id', $p->id),
                ])->values()->all(),
                'submission' => $submission ? [
                    'proof_text' => $submission->proof_text,
                    'proof_image_url' => $submission->proof_image_path ? asset('storage/' . $submission->proof_image_path) : null,
                    'status' => $submission->status,
                    'reviews' => $reviews,
                ] : null,
            ],
        ];
    })->all();
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6"
     x-data="{
        nodes: @js($nodePayloads),
        selectedNode: null,
        showCelebrationModal: false,
        isTreeMastered: @js($isTreeMastered),
        celebrationStorageKey: 'habitree_celebrated_{{ auth()->id() }}_{{ $activeTree->slug }}',
        imagePreview: null,
        imageName: '',
        init() {
            if (this.isTreeMastered && !localStorage.getItem(this.celebrationStorageKey)) {
                localStorage.setItem(this.celebrationStorageKey, '1');
                this.celebrate();
            }
        },
        refreshIcons() {
            this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
        },
        celebrate() {
            this.showCelebrationModal = true;
            const colors = ['#22D3EE', '#FBBF24', '#34D399'];
            const fire = () => {
                if (!window.confetti) return;
                window.confetti({ particleCount: 120, spread: 85, origin: { y: 0.55 }, colors });
                setTimeout(() => {
                    window.confetti({ particleCount: 70, angle: 60, spread: 65, origin: { x: 0.1, y: 0.65 }, colors });
                    window.confetti({ particleCount: 70, angle: 120, spread: 65, origin: { x: 0.9, y: 0.65 }, colors });
                }, 250);
            };
            if (window.confetti) { fire(); } else { window.addEventListener('load', fire, { once: true }); }
        },
        openNode(nodeId) {
            this.selectedNode = this.nodes[nodeId] || null;
            this.imagePreview = null;
            this.imageName = '';
            this.refreshIcons();
        },
        closeModal() {
            this.selectedNode = null;
            this.showCelebrationModal = false;
            this.imagePreview = null;
            this.imageName = '';
        },
        handleImageChange(event) {
            const file = event.target.files[0];
            if (!file) {
                this.imagePreview = null;
                this.imageName = '';
                return;
            }
            this.imageName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => { this.imagePreview = e.target.result; };
            reader.readAsDataURL(file);
        },
        clearImage() {
            this.imagePreview = null;
            this.imageName = '';
            const input = document.getElementById('proof_image_input');
            if (input) input.value = '';
        }
     }"
     x-init="init()"
     @keydown.escape.window="closeModal()">

    @if($isTreeMastered)
        <!-- Banner Skill Tree Mastered (7/7) -->
        <div class="relative overflow-hidden bg-gradient-to-r from-emerald-500/[0.15] via-slate-900/80 to-cyan-500/10 border border-emerald-500/40 rounded-2xl p-5 sm:p-6 shadow-[0_0_40px_-10px_rgba(16,185,129,0.35)]">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-400/15 border border-emerald-400/40 flex items-center justify-center shrink-0 text-emerald-300">
                        <i data-lucide="award" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-400/15 border border-emerald-400/30 text-[11px] font-bold uppercase tracking-wider text-emerald-300">
                            Skill Tree Mastered (7/7)
                        </span>
                        <h2 class="font-display font-bold text-xl sm:text-2xl text-white mt-1.5">Selamat! Kamu Menaklukkan {{ $activeTree->title }}</h2>
                        <p class="text-sm text-slate-300 mt-1">
                            Node 7 (Capstone) telah disetujui. Lencana <strong class="text-emerald-300">Master {{ $activeTree->class_name }}</strong> &amp; Sertifikat Digital resmi terbuka di profilmu!
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <button type="button" @click="celebrate()"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-display font-bold text-xs transition cursor-pointer">
                        <i data-lucide="party-popper" class="w-4 h-4"></i>
                        <span>Rayakan Pencapaian</span>
                    </button>
                    <a href="{{ route('profile.certificate', $activeTree->slug) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-display font-bold text-xs transition">
                        <i data-lucide="scroll-text" class="w-4 h-4"></i>
                        <span>Lihat Sertifikat</span>
                    </a>
                    <a href="{{ route('profile.rpg') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-white/10 text-slate-100 font-semibold text-xs transition">
                        <i data-lucide="trophy" class="w-4 h-4 text-amber-400"></i>
                        <span>Lihat Badge di Profil</span>
                    </a>
                    @if($nextIncompleteTree)
                        <a href="{{ route('skill-trees.show', $nextIncompleteTree->slug) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-cyan-400/10 hover:bg-cyan-400/20 border border-cyan-400/40 text-cyan-300 font-display font-bold text-xs transition">
                            <span>Lanjut: {{ $nextIncompleteTree->title }}</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Selector 3 Class -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        @foreach($skillTrees as $tree)
            @php
                $tabTheme = $themes[$tree->accent_color] ?? $themes['cyan'];
                $isActive = $tree->id === $activeTree->id;
                $doneCount = $treeProgress[$tree->id] ?? 0;
                // Lingkar progres: keliling r=16 ≈ 100.53
                $ringOffset = round(100.53 * (1 - min(7, $doneCount) / 7), 2);
            @endphp
            <a href="{{ route('skill-trees.show', $tree->slug) }}"
               @if($isActive) aria-current="page" @endif
               class="group rounded-2xl border p-4 transition-all duration-200 flex items-center justify-between gap-3 {{ $isActive ? $tabTheme['tabActive'] : 'border-white/[0.06] bg-slate-900/50 hover:border-white/15 hover:bg-slate-900/70' }}">
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-widest {{ $tabTheme['text'] }}">{{ $tree->class_name }}</div>
                    <div class="font-display font-bold text-base text-white truncate mt-0.5">{{ $tree->title }}</div>
                </div>
                <div class="relative w-11 h-11 shrink-0">
                    <svg viewBox="0 0 40 40" class="w-11 h-11 -rotate-90" aria-hidden="true">
                        <circle cx="20" cy="20" r="16" fill="none" stroke-width="3.5" class="stroke-slate-800" />
                        <circle cx="20" cy="20" r="16" fill="none" stroke-width="3.5" stroke-linecap="round"
                                class="{{ $tabTheme['ring'] }} transition-all duration-500"
                                stroke-dasharray="100.53" stroke-dashoffset="{{ $ringOffset }}" />
                    </svg>
                    <span class="absolute inset-0 flex items-center justify-center font-display text-[10px] font-bold text-slate-200">{{ $doneCount }}/7</span>
                </div>
            </a>
        @endforeach
    </div>

    <!-- Header Jalur Aktif -->
    <div class="relative overflow-hidden bg-gradient-to-br {{ $theme['header'] }} border rounded-2xl p-5 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">
            <div class="flex-1 min-w-0">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-bold uppercase tracking-wider {{ $theme['chip'] }}">
                    {{ $activeTree->class_name }}
                </span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-white mt-2 tracking-tight">{{ $activeTree->title }}</h1>
                <p class="text-sm text-slate-400 mt-1.5 max-w-2xl leading-relaxed">{{ $activeTree->description }}</p>

                <div class="mt-4 max-w-md">
                    <div class="flex items-center justify-between text-xs mb-1.5">
                        <span class="text-slate-400"><strong class="text-white font-display">{{ $activeDone }}</strong> dari 7 Misi Selesai</span>
                        <span class="font-display font-bold {{ $accentText }}">{{ round($activeDone / 7 * 100) }}%</span>
                    </div>
                    <div class="h-2 bg-slate-800/80 rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $theme['bar'] }} transition-all duration-500" style="width: {{ round($activeDone / 7 * 100) }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Legenda Status -->
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-x-4 gap-y-1.5 text-[11px] text-slate-400 lg:justify-end lg:max-w-xs">
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-slate-600"></span> Terkunci</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span> Siap Dikerjakan</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400"></span> Menunggu Review</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Perlu Revisi</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> Lulus</span>
            </div>
        </div>
    </div>

    <!-- Peta Pohon 7 Node (Desktop) -->
    <div class="hidden lg:block relative bg-[#0B1120]/60 border border-white/[0.06] rounded-3xl p-6 md:p-10 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#1e293b_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none" aria-hidden="true"></div>

        <div class="relative w-full h-[640px]">
            <!-- Garis Penghubung SVG -->
            <svg viewBox="0 0 1000 640" preserveAspectRatio="none" class="absolute inset-0 w-full h-full pointer-events-none" aria-hidden="true">
                @foreach($edges as [$fromNum, $toNum])
                    @php
                        $toStatus = $nodesByNum->get($toNum)?->user_status ?? 'LOCKED';
                        $edgeClass = match ($toStatus) {
                            'APPROVED' => 'stroke-emerald-400/60',
                            'LOCKED' => 'stroke-slate-700',
                            default => 'stroke-cyan-400/60',
                        };
                        $x1 = $coords[$fromNum]['x'];
                        $y1 = $coords[$fromNum]['y'];
                        $x2 = $coords[$toNum]['x'];
                        $y2 = $coords[$toNum]['y'];
                        $midY = ($y1 + $y2) / 2;
                    @endphp
                    <path d="M {{ $x1 }} {{ $y1 }} C {{ $x1 }} {{ $midY }}, {{ $x2 }} {{ $midY }}, {{ $x2 }} {{ $y2 }}"
                          fill="none"
                          class="{{ $edgeClass }}"
                          stroke-width="2.5"
                          stroke-linecap="round"
                          vector-effect="non-scaling-stroke"
                          @if($toStatus === 'LOCKED') stroke-dasharray="6 6" @endif />
                @endforeach
            </svg>

            <!-- Kartu Node -->
            @foreach($nodes as $node)
                @php
                    $pos = $coords[$node->node_number];
                    $isCapstone = $node->node_number === 7;
                    $status = $node->user_status;
                    $nodeIcon = $nodeIcons[$activeTree->slug][$node->node_number] ?? 'circle-dot';
                @endphp
                {{-- Pembungkus solid agar garis SVG tidak tembus kartu transparan --}}
                <div class="absolute z-10 rounded-2xl bg-[#0B1120] transition-all duration-200 {{ $status === 'LOCKED' ? '' : 'hover:-translate-y-1' }} {{ $isCapstone ? 'w-72' : 'w-56' }}"
                     style="left: {{ $pos['left'] }}; top: {{ $pos['top'] }}; transform: translate(-50%, -50%);">
                    <button type="button"
                            @click="openNode({{ $node->id }})"
                            aria-label="Detail misi {{ $node->title }} ({{ $status }})"
                            class="w-full text-left rounded-2xl p-3.5 transition-all duration-200 {{ $nodeCardStyles[$status] ?? $nodeCardStyles['LOCKED'] }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest {{ $isCapstone ? 'text-amber-300' : 'text-slate-400' }}">
                                <span class="w-6 h-6 rounded-lg flex items-center justify-center {{ $isCapstone ? 'bg-amber-400/15 text-amber-300' : 'bg-white/[0.05] text-slate-300' }}">
                                    <i data-lucide="{{ $isCapstone ? 'crown' : $nodeIcon }}" class="w-3.5 h-3.5"></i>
                                </span>
                                {{ $isCapstone ? 'Capstone Challenge' : 'Node ' . $node->node_number }}
                            </span>
                            @if($status === 'LOCKED')
                                <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-500"></i>
                            @elseif($status === 'APPROVED')
                                <span class="w-5 h-5 rounded-full bg-emerald-500 text-slate-950 flex items-center justify-center">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </span>
                            @endif
                        </div>

                        <div class="font-display font-bold {{ $isCapstone ? 'text-base' : 'text-sm' }} text-white leading-snug mt-2">
                            {{ $node->title }}
                        </div>

                        <div class="mt-2.5 flex items-center justify-between gap-2">
                            @if($status === 'UNLOCKED')
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-cyan-400/15 text-cyan-300 text-[9px] font-bold tracking-wider">
                                    <span class="relative flex w-1.5 h-1.5">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full w-1.5 h-1.5 bg-cyan-400"></span>
                                    </span>
                                    SIAP DIKERJAKAN
                                </span>
                            @elseif($status === 'PENDING')
                                <span class="px-2 py-0.5 rounded-full bg-amber-400/15 text-amber-300 text-[9px] font-bold tracking-wider">MENUNGGU REVIEW ({{ $node->approve_count }}/2)</span>
                            @elseif($status === 'REJECTED')
                                <span class="px-2 py-0.5 rounded-full bg-rose-500/15 text-rose-300 text-[9px] font-bold tracking-wider">PERLU REVISI</span>
                            @elseif($status === 'APPROVED')
                                <span class="px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 text-[9px] font-bold tracking-wider">LULUS</span>
                            @else
                                <span class="text-[10px] text-slate-500">
                                    Butuh N{{ $node->prerequisites->pluck('node_number')->implode(', N') }}
                                </span>
                            @endif
                            <span class="font-display text-[11px] font-bold text-amber-400 shrink-0">+{{ $node->xp_reward }} XP</span>
                        </div>
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Timeline Node (Mobile & Tablet) -->
    <div class="lg:hidden relative bg-[#0B1120]/60 border border-white/[0.06] rounded-3xl p-4 sm:p-6 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#1e293b_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none" aria-hidden="true"></div>
        <div class="relative pl-6 border-l-2 border-dashed border-slate-800 space-y-4 ml-2">
            @foreach($nodes as $node)
                @php
                    $isCapstone = $node->node_number === 7;
                    $status = $node->user_status;
                    $nodeIcon = $nodeIcons[$activeTree->slug][$node->node_number] ?? 'circle-dot';
                    $dotColor = match ($status) {
                        'APPROVED' => 'bg-emerald-400',
                        'PENDING' => 'bg-amber-400',
                        'REJECTED' => 'bg-rose-500',
                        'UNLOCKED' => 'bg-cyan-400 animate-pulse',
                        default => 'bg-slate-700',
                    };
                    $statusLabel = match ($status) {
                        'APPROVED' => 'Lulus',
                        'PENDING' => 'Menunggu Review (' . $node->approve_count . '/2)',
                        'REJECTED' => 'Perlu Revisi',
                        'UNLOCKED' => 'Siap Dikerjakan',
                        default => 'Terkunci',
                    };
                @endphp
                <div class="relative">
                    <span class="absolute -left-[33px] top-6 w-3.5 h-3.5 rounded-full ring-4 ring-[#0B1120] {{ $dotColor }}"></span>
                    <div class="rounded-2xl bg-[#0B1120]">
                        <button type="button"
                                @click="openNode({{ $node->id }})"
                                class="w-full rounded-2xl p-4 text-left transition {{ $nodeCardStyles[$status] ?? $nodeCardStyles['LOCKED'] }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest {{ $isCapstone ? 'text-amber-300' : 'text-slate-400' }}">
                                    <i data-lucide="{{ $isCapstone ? 'crown' : $nodeIcon }}" class="w-3.5 h-3.5"></i>
                                    {{ $isCapstone ? 'Capstone Challenge' : 'Node ' . $node->node_number }}
                                </span>
                                <span class="font-display text-xs font-bold text-amber-400">+{{ $node->xp_reward }} XP</span>
                            </div>
                            <div class="font-display font-bold text-base text-white mt-1">{{ $node->title }}</div>
                            <div class="mt-2 flex items-center justify-between text-xs">
                                <span class="text-slate-500">
                                    {{ $node->prerequisites->isEmpty() ? 'Node Awal' : 'Syarat: Node ' . $node->prerequisites->pluck('node_number')->implode(' & ') }}
                                </span>
                                <span class="font-semibold text-slate-300">{{ $statusLabel }}</span>
                            </div>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Slide-Over Drawer Detail Misi -->
    <div x-show="selectedNode !== null" style="display: none;" class="fixed inset-0 z-50 flex justify-end" role="dialog" aria-modal="true">
        <div x-show="selectedNode !== null"
             x-transition.opacity.duration.200ms
             @click="closeModal()"
             class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

        <aside x-show="selectedNode !== null"
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-200"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="translate-x-full"
               class="relative w-full max-w-lg h-full overflow-y-auto bg-[#0F172A] border-l border-white/10 shadow-2xl">
            <template x-if="selectedNode">
                <div>
                    <!-- Header Drawer -->
                    <div class="sticky top-0 z-10 bg-[#0F172A]/95 backdrop-blur-md border-b border-white/[0.06] px-6 py-5">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase tracking-widest"
                                          :class="selectedNode.node_number === 7 ? 'text-amber-300' : 'text-slate-400'"
                                          x-text="selectedNode.node_number === 7 ? 'Capstone Challenge • Node 7' : 'Node ' + selectedNode.node_number"></span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider"
                                          :class="{
                                            'bg-slate-800 text-slate-400': selectedNode.user_status === 'LOCKED',
                                            'bg-cyan-400/15 text-cyan-300': selectedNode.user_status === 'UNLOCKED',
                                            'bg-amber-400/15 text-amber-300': selectedNode.user_status === 'PENDING',
                                            'bg-rose-500/15 text-rose-300': selectedNode.user_status === 'REJECTED',
                                            'bg-emerald-500/15 text-emerald-300': selectedNode.user_status === 'APPROVED'
                                          }"
                                          x-text="({ LOCKED: 'TERKUNCI', UNLOCKED: 'SIAP DIKERJAKAN', PENDING: 'MENUNGGU REVIEW', REJECTED: 'PERLU REVISI', APPROVED: 'LULUS' })[selectedNode.user_status]"></span>
                                </div>
                                <h2 class="font-display font-bold text-xl sm:text-2xl text-white mt-1.5 leading-snug" x-text="selectedNode.title"></h2>
                                <span class="inline-flex items-center gap-1 mt-2 px-2.5 py-1 rounded-full bg-amber-400/10 border border-amber-400/30 font-display text-xs font-bold text-amber-300">
                                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                    <span x-text="'+' + selectedNode.xp_reward + ' XP'"></span>
                                </span>
                            </div>
                            <button type="button" @click="closeModal()"
                                    aria-label="Tutup detail misi"
                                    class="p-2 rounded-xl bg-white/[0.04] border border-white/[0.08] text-slate-400 hover:text-white transition cursor-pointer shrink-0">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="px-6 py-6 space-y-5">
                        <p class="text-sm text-slate-300 leading-relaxed" x-text="selectedNode.description"></p>

                        <!-- Box Instruksi Misi -->
                        <div class="bg-slate-950/70 border border-white/[0.06] rounded-2xl p-4 space-y-2">
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider {{ $accentText }}">
                                <i data-lucide="target" class="w-4 h-4"></i>
                                <span>Instruksi Misi</span>
                            </div>
                            <p class="text-sm text-slate-100 leading-relaxed" x-text="selectedNode.quest_prompt"></p>
                        </div>

                        <!-- Syarat Bukti & Prasyarat -->
                        <div class="bg-slate-950/40 border border-white/[0.06] rounded-2xl p-4 space-y-2.5">
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                                <i data-lucide="list-checks" class="w-4 h-4"></i>
                                <span>Syarat Bukti &amp; Prasyarat</span>
                            </div>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                Kirim catatan praktik (min. 10 karakter) dan/atau foto bukti (JPG/PNG/WebP, maks. 2MB). Butuh <strong class="text-slate-200">2 Approve</strong> komunitas di Guild Hall untuk lulus.
                            </p>
                            <template x-if="selectedNode.prerequisites.length > 0">
                                <div class="flex flex-wrap gap-2 pt-1">
                                    <template x-for="prereq in selectedNode.prerequisites" :key="prereq.node_number">
                                        <span class="px-2.5 py-1 rounded-lg text-[11px] font-medium border"
                                              :class="prereq.is_missing
                                                ? 'bg-rose-500/10 border-rose-500/30 text-rose-300'
                                                : 'bg-emerald-500/10 border-emerald-500/30 text-emerald-300'"
                                              x-text="(prereq.is_missing ? 'Belum lulus · ' : 'Lulus · ') + 'Node ' + prereq.node_number + ': ' + prereq.title">
                                        </span>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- LOCKED -->
                        <template x-if="selectedNode.user_status === 'LOCKED'">
                            <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-900/60 border border-slate-800 text-sm text-slate-400">
                                <i data-lucide="lock" class="w-4 h-4 mt-0.5 shrink-0"></i>
                                <span>Misi ini masih terkunci. Luluskan semua node prasyarat terlebih dahulu.</span>
                            </div>
                        </template>

                        <!-- Box Feedback Revisi -->
                        <template x-if="selectedNode.user_status === 'REJECTED' && selectedNode.submission">
                            <div class="bg-rose-500/10 border border-rose-500/30 rounded-xl p-4 text-rose-200 space-y-2">
                                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-rose-300">
                                    <i data-lucide="message-square-warning" class="w-4 h-4"></i>
                                    <span>Catatan Revisi dari Reviewer</span>
                                </div>
                                <template x-for="rev in selectedNode.submission.reviews" :key="rev.id">
                                    <div class="text-xs bg-slate-950/50 border border-rose-500/20 rounded-lg p-2.5">
                                        <span class="font-semibold" x-text="rev.reviewer_name + ': '"></span>
                                        <span x-text="rev.feedback"></span>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- Form Upload Bukti (UNLOCKED / REJECTED) -->
                        <template x-if="selectedNode.user_status === 'UNLOCKED' || selectedNode.user_status === 'REJECTED'">
                            <form method="POST"
                                  :action="selectedNode.submit_url"
                                  enctype="multipart/form-data"
                                  x-data="{ submitting: false }"
                                  @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
                                  class="space-y-4 pt-5 border-t border-white/[0.06]">
                                @csrf
                                <div>
                                    <label for="proof_text_input" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                                        Cerita Bukti Praktik
                                    </label>
                                    <textarea id="proof_text_input"
                                              name="proof_text"
                                              rows="4"
                                              placeholder="Jelaskan apa yang kamu lakukan, angka/hasilnya, dan refleksimu (min. 10 karakter)..."
                                              class="w-full rounded-xl bg-slate-950/80 border border-slate-800 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 text-slate-100 px-3.5 py-2.5 text-sm outline-none placeholder:text-slate-600"></textarea>
                                </div>

                                <div>
                                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Foto Bukti (Opsional)</span>
                                    <label for="proof_image_input"
                                           class="block border-2 border-dashed border-slate-700 hover:border-cyan-400 rounded-2xl p-6 text-center bg-slate-950/40 transition cursor-pointer">
                                        <div x-show="!imagePreview" class="flex flex-col items-center gap-2">
                                            <span class="w-11 h-11 rounded-xl bg-cyan-400/10 text-cyan-300 flex items-center justify-center">
                                                <i data-lucide="image-up" class="w-5 h-5"></i>
                                            </span>
                                            <span class="text-sm font-semibold text-slate-200">Klik untuk memilih foto bukti</span>
                                            <span class="text-[11px] text-slate-500">JPG, PNG, atau WebP &bull; maks. 2MB</span>
                                        </div>
                                        <div x-show="imagePreview" class="flex flex-col items-center gap-2">
                                            <img :src="imagePreview" alt="Preview foto bukti" class="max-h-48 rounded-xl border border-white/10 object-cover">
                                            <span class="text-xs text-slate-400 truncate max-w-full" x-text="imageName"></span>
                                        </div>
                                        <input id="proof_image_input"
                                               type="file"
                                               name="proof_image"
                                               accept="image/jpeg,image/png,image/webp"
                                               @change="handleImageChange($event)"
                                               class="sr-only" />
                                    </label>
                                    <button type="button" x-show="imagePreview" @click="clearImage()"
                                            class="mt-2 text-xs text-rose-400 hover:text-rose-300 font-semibold cursor-pointer">
                                        Hapus foto terpilih
                                    </button>
                                </div>

                                <button type="submit"
                                        :disabled="submitting"
                                        class="w-full py-3 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-display font-bold text-sm shadow-[0_0_25px_-5px_rgba(34,211,238,0.5)] transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span x-text="submitting ? 'Mengirim Bukti...' : (selectedNode.user_status === 'REJECTED' ? 'Kirim Ulang Bukti Misi' : 'Kirim Bukti Misi')"></span>
                                </button>
                            </form>
                        </template>

                        <!-- Bukti Terkirim (PENDING / APPROVED) -->
                        <template x-if="(selectedNode.user_status === 'PENDING' || selectedNode.user_status === 'APPROVED') && selectedNode.submission">
                            <div class="space-y-3 pt-5 border-t border-white/[0.06]">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Bukti Terkirim</span>
                                    <span x-show="selectedNode.user_status === 'PENDING'" class="text-xs font-semibold text-amber-300"
                                          x-text="selectedNode.approve_count + '/2 Approve • ' + selectedNode.reject_count + '/2 Revisi'"></span>
                                    <span x-show="selectedNode.user_status === 'APPROVED'" class="text-xs font-semibold text-emerald-400">Misi Lulus &amp; XP Diterima</span>
                                </div>

                                <template x-if="selectedNode.submission.proof_text">
                                    <div class="p-3.5 rounded-xl bg-slate-950/70 border border-white/[0.06] text-sm text-slate-200 whitespace-pre-line"
                                         x-text="selectedNode.submission.proof_text"></div>
                                </template>

                                <template x-if="selectedNode.submission.proof_image_url">
                                    <img :src="selectedNode.submission.proof_image_url" alt="Foto bukti misi"
                                         class="w-full aspect-video rounded-xl border border-white/[0.06] object-cover">
                                </template>

                                <template x-if="selectedNode.submission.reviews.length > 0">
                                    <div class="space-y-2">
                                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Feedback Komunitas</div>
                                        <template x-for="rev in selectedNode.submission.reviews" :key="rev.id">
                                            <div class="text-xs p-3 rounded-xl bg-slate-950/70 border border-white/[0.06] text-slate-300">
                                                <span class="font-bold"
                                                      :class="rev.decision === 'approve' ? 'text-emerald-400' : 'text-rose-400'"
                                                      x-text="rev.reviewer_name + ' • ' + (rev.decision === 'approve' ? 'Disetujui' : 'Minta Revisi')"></span>
                                                <p class="mt-1" x-text="rev.feedback"></p>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </aside>
    </div>

    <!-- Modal Perayaan Skill Tree Mastery -->
    @if($isTreeMastered)
        <div x-show="showCelebrationModal"
             x-transition.opacity.duration.200ms
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
            <div @click.outside="showCelebrationModal = false"
                 class="w-full max-w-lg bg-[#0F172A] border border-emerald-500/40 rounded-3xl p-6 sm:p-8 shadow-[0_0_60px_-15px_rgba(16,185,129,0.5)] text-center space-y-5">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-amber-400 via-emerald-400 to-cyan-400 text-slate-950 flex items-center justify-center">
                    <i data-lucide="trophy" class="w-8 h-8"></i>
                </div>
                <div class="space-y-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-400/15 border border-emerald-400/30 text-xs font-bold uppercase tracking-wider text-emerald-300">
                        Skill Tree Mastered (7/7)
                    </span>
                    <h2 class="font-display font-bold text-2xl sm:text-3xl text-white">Capstone Challenge Ditaklukkan!</h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Kamu telah menyelesaikan seluruh 7 misi pada <strong class="text-white">{{ $activeTree->title }}</strong> dan membuka gelar <strong class="{{ $accentText }}">Master {{ $activeTree->class_name }}</strong>.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ route('profile.certificate', $activeTree->slug) }}"
                       class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-display font-bold text-sm transition">
                        Buka Sertifikat Digital
                    </a>
                    <a href="{{ route('profile.rpg') }}"
                       class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 text-slate-100 font-semibold text-sm transition">
                        Lihat Badge Profil
                    </a>
                </div>
                @if($nextIncompleteTree)
                    <div class="pt-2 border-t border-white/[0.06]">
                        <a href="{{ route('skill-trees.show', $nextIncompleteTree->slug) }}"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-400 hover:text-cyan-300 transition">
                            Lanjutkan ke Skill Tree berikutnya: {{ $nextIncompleteTree->title }} &rarr;
                        </a>
                    </div>
                @endif
                <button type="button" @click="showCelebrationModal = false" class="text-xs text-slate-500 hover:text-slate-300 cursor-pointer">
                    Tutup Jendela Ini
                </button>
            </div>
        </div>
    @endif
</div>
@endsection
