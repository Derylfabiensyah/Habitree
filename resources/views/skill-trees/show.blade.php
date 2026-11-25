@extends('layouts.app')

@section('title', $activeTree->title . ' — Habitree')

@section('content')
@php
    $accentHex = match($activeTree->accent_color) {
        'amber' => '#FBBF24',
        'cyan' => '#22D3EE',
        'emerald' => '#34D399',
        default => '#22D3EE',
    };

    $accentText = match($activeTree->accent_color) {
        'amber' => 'text-amber-400',
        'cyan' => 'text-cyan-400',
        'emerald' => 'text-emerald-400',
        default => 'text-cyan-400',
    };

    $accentBorderUnlocked = match($activeTree->accent_color) {
        'amber' => 'border-amber-400 shadow-lg shadow-amber-500/25',
        'cyan' => 'border-cyan-400 shadow-lg shadow-cyan-500/30',
        'emerald' => 'border-emerald-400 shadow-lg shadow-emerald-500/25',
        default => 'border-cyan-400 shadow-lg shadow-cyan-500/30',
    };

    $accentDot = match($activeTree->accent_color) {
        'amber' => 'bg-amber-400',
        'cyan' => 'bg-cyan-400',
        'emerald' => 'bg-emerald-400',
        default => 'bg-cyan-400',
    };

    $headerAccentBorder = match($activeTree->accent_color) {
        'amber' => 'border-amber-400/35 shadow-lg shadow-amber-500/5',
        'cyan' => 'border-cyan-400/35 shadow-lg shadow-cyan-500/5',
        'emerald' => 'border-emerald-400/35 shadow-lg shadow-emerald-500/5',
        default => 'border-cyan-400/35',
    };

    $nodeIcons = [
        'literasi-keuangan' => [
            1 => 'wallet',
            2 => 'pie-chart',
            3 => 'scale',
            4 => 'shield',
            5 => 'ban',
            6 => 'trending-up',
            7 => 'crown',
        ],
        'gaya-hidup-sehat' => [
            1 => 'moon',
            2 => 'droplets',
            3 => 'utensils',
            4 => 'activity',
            5 => 'smartphone-off',
            6 => 'timer',
            7 => 'sparkles',
        ],
        'aksi-hijau-sosial' => [
            1 => 'search',
            2 => 'shopping-bag',
            3 => 'recycle',
            4 => 'zap',
            5 => 'leaf',
            6 => 'heart-handshake',
            7 => 'megaphone',
        ],
    ];

    // Peta node berdasarkan node_number (1..7)
    $nodesByNum = $nodes->keyBy('node_number');

    // Koordinat pusat masing-masing node pada kanvas SVG 1000 x 640
    $coords = [
        1 => ['x' => 500, 'y' => 75,  'left' => '50%', 'top' => '75px'],
        2 => ['x' => 300, 'y' => 235, 'left' => '30%', 'top' => '235px'],
        3 => ['x' => 700, 'y' => 235, 'left' => '70%', 'top' => '235px'],
        4 => ['x' => 180, 'y' => 405, 'left' => '18%', 'top' => '405px'],
        5 => ['x' => 500, 'y' => 405, 'left' => '50%', 'top' => '405px'],
        6 => ['x' => 820, 'y' => 405, 'left' => '82%', 'top' => '405px'],
        7 => ['x' => 500, 'y' => 565, 'left' => '50%', 'top' => '565px'],
    ];

    // Sisi DAG: [fromNodeNumber, toNodeNumber]
    $edges = [
        [1, 2], [1, 3],
        [2, 4], [2, 5],
        [3, 5], [3, 6],
        [4, 7], [5, 7], [6, 7],
    ];

    // Siapkan payload JSON bersih untuk Alpine Quest Modal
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
        celebrate() {
            this.showCelebrationModal = true;
            const fire = () => {
                if (!window.confetti) return;
                window.confetti({
                    particleCount: 120,
                    spread: 85,
                    origin: { y: 0.55 },
                    colors: ['#22D3EE', '#FBBF24', '#34D399']
                });
                setTimeout(() => {
                    window.confetti({
                        particleCount: 70,
                        angle: 60,
                        spread: 65,
                        origin: { x: 0.1, y: 0.65 },
                        colors: ['#22D3EE', '#FBBF24', '#34D399']
                    });
                    window.confetti({
                        particleCount: 70,
                        angle: 120,
                        spread: 65,
                        origin: { x: 0.9, y: 0.65 },
                        colors: ['#22D3EE', '#FBBF24', '#34D399']
                    });
                }, 250);
            };

            if (window.confetti) {
                fire();
            } else {
                window.addEventListener('load', fire, { once: true });
            }
        },
        openNode(nodeId) {
            this.selectedNode = this.nodes[nodeId] || null;
            this.imagePreview = null;
            this.imageName = '';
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
            reader.onload = (e) => {
                this.imagePreview = e.target.result;
            };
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
        <!-- Skill Tree Mastered (7/7) Celebration Banner -->
        <div class="relative overflow-hidden bg-gradient-to-r from-emerald-950/90 via-slate-900 to-cyan-950/80 border-2 border-emerald-400/70 rounded-2xl p-5 sm:p-6 shadow-xl shadow-emerald-500/15">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-400/20 border border-emerald-400/50 flex items-center justify-center shrink-0 text-emerald-300">
                        <i data-lucide="award" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-emerald-400/20 border border-emerald-400/40 text-[11px] font-bold uppercase tracking-wider text-emerald-300">
                            <span>Skill Tree Mastered (7/7)</span>
                        </div>
                        <h2 class="font-display font-bold text-xl sm:text-2xl text-slate-50 mt-1.5">
                            Selamat! Kamu Menaklukkan {{ $activeTree->title }}
                        </h2>
                        <p class="text-sm text-slate-300 mt-1">
                            Node 7 (Capstone) telah disetujui. Lencana <strong class="text-emerald-300">Master {{ $activeTree->class_name }}</strong> &amp; Sertifikat Digital resmi terbuka di profilmu!
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <button type="button"
                            @click="celebrate()"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-display font-bold text-xs shadow-lg shadow-amber-500/20 transition cursor-pointer">
                        <i data-lucide="party-popper" class="w-4 h-4"></i>
                        <span>Rayakan Pencapaian</span>
                    </button>

                    <a href="{{ route('profile.certificate', $activeTree->slug) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-display font-bold text-xs shadow-lg shadow-emerald-500/20 transition">
                        <i data-lucide="scroll-text" class="w-4 h-4"></i>
                        <span>Lihat Sertifikat</span>
                    </a>

                    <a href="{{ route('profile.rpg') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-slate-100 font-semibold text-xs transition">
                        <i data-lucide="trophy" class="w-4 h-4 text-amber-400"></i>
                        <span>Lihat Badge di Profil</span>
                    </a>

                    @if($nextIncompleteTree)
                        <a href="{{ route('skill-trees.show', $nextIncompleteTree->slug) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-cyan-400/15 hover:bg-cyan-400/25 border border-cyan-400/50 text-cyan-300 font-display font-bold text-xs transition">
                            <span>Lanjut: {{ $nextIncompleteTree->title }}</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Topic Switcher Tabs (3 Skill Trees) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        @foreach($skillTrees as $tree)
            @php
                $isActive = $tree->id === $activeTree->id;
                $doneCount = $treeProgress[$tree->id] ?? 0;
                $tabAccent = match($tree->accent_color) {
                    'amber' => $isActive ? 'border-amber-400 bg-slate-900 shadow-lg shadow-amber-500/10' : 'border-slate-800 bg-slate-900/50 hover:border-slate-700',
                    'cyan' => $isActive ? 'border-cyan-400 bg-slate-900 shadow-lg shadow-cyan-500/10' : 'border-slate-800 bg-slate-900/50 hover:border-slate-700',
                    'emerald' => $isActive ? 'border-emerald-400 bg-slate-900 shadow-lg shadow-emerald-500/10' : 'border-slate-800 bg-slate-900/50 hover:border-slate-700',
                    default => 'border-slate-800 bg-slate-900/50',
                };
                $tabLabelColor = match($tree->accent_color) {
                    'amber' => 'text-amber-400',
                    'cyan' => 'text-cyan-400',
                    'emerald' => 'text-emerald-400',
                    default => 'text-cyan-400',
                };
            @endphp
            <a href="{{ route('skill-trees.show', $tree->slug) }}"
               class="rounded-2xl border-2 p-4 transition flex items-center justify-between gap-3 {{ $tabAccent }}">
                <div class="min-w-0">
                    <div class="text-[11px] font-bold uppercase tracking-wider {{ $tabLabelColor }}">{{ $tree->class_name }}</div>
                    <div class="font-display font-bold text-base text-slate-50 truncate">{{ $tree->title }}</div>
                </div>
                <div class="shrink-0 px-2.5 py-1 rounded-full bg-slate-950 border border-slate-800 font-display text-xs font-bold text-slate-200">
                    {{ $doneCount }}/7
                </div>
            </a>
        @endforeach
    </div>

    <!-- Active Skill Tree Banner & Legend -->
    <div class="bg-slate-900/80 backdrop-blur-md border {{ $headerAccentBorder }} rounded-2xl p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="px-2.5 py-0.5 rounded-full bg-slate-950 border border-slate-800 text-xs font-bold {{ $accentText }}">
                    {{ $activeTree->class_name }}
                </span>
                <span class="text-xs text-slate-400">
                    Progres: <strong class="text-slate-100">{{ $treeProgress[$activeTree->id] ?? 0 }} / 7 Quest</strong>
                </span>
            </div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-slate-50 mt-2">{{ $activeTree->title }}</h1>
            <p class="text-sm text-slate-400 mt-1 max-w-2xl">{{ $activeTree->description }}</p>
            <p class="text-xs text-slate-500 mt-2">
                Selesaikan setiap node secara berurutan hingga <span class="text-slate-300 font-semibold">Node 7 (Capstone)</span> untuk menguasai skill praktis dan membuka sertifikat digital.
            </p>
        </div>

        <!-- Status Legend -->
        <div class="flex flex-wrap items-center gap-2.5 text-xs">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-950 border border-slate-800 text-slate-400">
                <span class="w-2 h-2 rounded-full bg-slate-600"></span> Locked
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-950 border border-cyan-500/40 text-cyan-300">
                <span class="w-2 h-2 rounded-full {{ $accentDot }} animate-pulse"></span> Unlocked
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-950 border border-amber-500/40 text-amber-300">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span> Pending
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-950 border border-red-500/40 text-red-300">
                <span class="w-2 h-2 rounded-full bg-red-500"></span> Revisi
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-950 border border-emerald-500/40 text-emerald-300">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Approved
            </span>
        </div>
    </div>

    <!-- Desktop Branching Skill Tree Graph (7 Nodes + SVG Connectors) -->
    <div class="hidden md:block bg-slate-900/70 border border-slate-800 rounded-2xl p-6 relative overflow-hidden">
        <div class="relative w-full h-[640px]">
            <!-- SVG Branch Connectors -->
            <svg viewBox="0 0 1000 640" preserveAspectRatio="none" class="absolute inset-0 w-full h-full pointer-events-none">
                @foreach($edges as [$fromNum, $toNum])
                    @php
                        $fromNode = $nodesByNum->get($fromNum);
                        $isUnlockedEdge = $fromNode && $fromNode->user_status === 'APPROVED';
                        $x1 = $coords[$fromNum]['x'];
                        $y1 = $coords[$fromNum]['y'];
                        $x2 = $coords[$toNum]['x'];
                        $y2 = $coords[$toNum]['y'];
                        $midY = ($y1 + $y2) / 2;
                    @endphp
                    <path d="M {{ $x1 }} {{ $y1 }} C {{ $x1 }} {{ $midY }}, {{ $x2 }} {{ $midY }}, {{ $x2 }} {{ $y2 }}"
                          fill="none"
                          stroke="{{ $isUnlockedEdge ? $accentHex : '#334155' }}"
                          stroke-width="{{ $isUnlockedEdge ? '3.5' : '2.5' }}"
                          stroke-opacity="{{ $isUnlockedEdge ? '0.85' : '0.65' }}"
                          @if(! $isUnlockedEdge) stroke-dasharray="7 6" @endif />
                @endforeach
            </svg>

            <!-- 7 Positioned Nodes -->
            @foreach($nodes as $node)
                @php
                    $pos = $coords[$node->node_number];
                    $isBoss = $node->node_number === 7;
                    $nodeIcon = $nodeIcons[$activeTree->slug][$node->node_number] ?? 'circle-dot';
                    $cardClass = match($node->user_status) {
                        'APPROVED' => 'bg-emerald-950/80 border-2 border-emerald-400 text-emerald-100 shadow-lg shadow-emerald-500/20 hover:-translate-y-1 cursor-pointer',
                        'PENDING'  => 'bg-slate-900 border-2 border-amber-400 text-amber-200 shadow-md shadow-amber-500/15 hover:-translate-y-1 cursor-pointer',
                        'REJECTED' => 'bg-red-950/70 border-2 border-red-500 text-red-100 shadow-md shadow-red-500/20 hover:-translate-y-1 cursor-pointer',
                        'UNLOCKED' => "bg-slate-900 border-2 {$accentBorderUnlocked} text-white hover:-translate-y-1 cursor-pointer",
                        default    => 'bg-slate-900/75 border border-slate-800 text-slate-500 opacity-55 hover:opacity-80 cursor-not-allowed',
                    };
                @endphp
                <button type="button"
                        @click="openNode({{ $node->id }})"
                        style="left: {{ $pos['left'] }}; top: {{ $pos['top'] }}; transform: translate(-50%, -50%);"
                        class="absolute {{ $isBoss ? 'w-64 p-4' : 'w-52 p-3.5' }} rounded-2xl transition-all duration-200 text-left z-10 {{ $cardClass }}">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <span class="inline-flex items-center gap-1.5 font-display text-[11px] font-bold uppercase tracking-wider opacity-85">
                            <i data-lucide="{{ $nodeIcon }}" class="w-3.5 h-3.5 {{ $node->user_status === 'APPROVED' ? 'text-emerald-400' : ($node->user_status === 'UNLOCKED' ? $accentText : '') }}"></i>
                            <span>{{ $isBoss ? 'Capstone • Node 7' : 'Node ' . $node->node_number }}</span>
                        </span>

                        @if($node->user_status === 'LOCKED')
                            <i data-lucide="lock" class="w-4 h-4 text-slate-500"></i>
                        @elseif($node->user_status === 'UNLOCKED')
                            <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase {{ $accentText }}">
                                <span class="w-2 h-2 rounded-full {{ $accentDot }} animate-pulse"></span>
                                Tersedia
                            </span>
                        @elseif($node->user_status === 'PENDING')
                            <span class="px-2 py-0.5 rounded-full bg-amber-400/20 text-amber-300 text-[10px] font-bold">
                                Pending ({{ $node->approve_count }}/2)
                            </span>
                        @elseif($node->user_status === 'REJECTED')
                            <span class="px-2 py-0.5 rounded-full bg-red-500/20 text-red-300 text-[10px] font-bold">
                                Revisi
                            </span>
                        @elseif($node->user_status === 'APPROVED')
                            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400"></i>
                        @endif
                    </div>

                    <div class="font-display font-bold {{ $isBoss ? 'text-base' : 'text-sm' }} leading-snug">
                        {{ $node->title }}
                    </div>

                    <div class="mt-2 flex items-center justify-between text-[11px] opacity-80">
                        <span class="font-display font-semibold text-amber-400">+{{ $node->xp_reward }} XP</span>
                        @if($node->prerequisites->isNotEmpty())
                            <span class="text-slate-400">
                                Syarat: N{{ $node->prerequisites->pluck('node_number')->implode(', N') }}
                            </span>
                        @else
                            <span class="text-slate-400">Fondasi</span>
                        @endif
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Mobile Responsive Node Timeline -->
    <div class="md:hidden relative pl-5 border-l-2 border-slate-800 space-y-3.5 ml-2">
        @foreach($nodes as $node)
            @php
                $isBoss = $node->node_number === 7;
                $nodeIcon = $nodeIcons[$activeTree->slug][$node->node_number] ?? 'circle-dot';
                $cardClass = match($node->user_status) {
                    'APPROVED' => 'bg-emerald-950/60 border-2 border-emerald-400 text-emerald-100 shadow-md shadow-emerald-500/15',
                    'PENDING'  => 'bg-slate-900 border-2 border-amber-400 text-amber-200',
                    'REJECTED' => 'bg-red-950/50 border-2 border-red-500 text-red-100',
                    'UNLOCKED' => "bg-slate-900 border-2 {$accentBorderUnlocked} text-white",
                    default    => 'bg-slate-900/50 border border-slate-800 text-slate-500 opacity-60',
                };
                $dotColor = match($node->user_status) {
                    'APPROVED' => 'bg-emerald-400',
                    'PENDING' => 'bg-amber-400',
                    'REJECTED' => 'bg-red-500',
                    'UNLOCKED' => $accentDot . ' animate-pulse',
                    default => 'bg-slate-700',
                };
            @endphp
            <div class="relative">
                <span class="absolute -left-[27px] top-6 w-3 h-3 rounded-full ring-4 ring-slate-950 {{ $dotColor }}"></span>
                <button type="button"
                        @click="openNode({{ $node->id }})"
                        class="w-full rounded-2xl p-4 text-left transition {{ $cardClass }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 font-display text-xs font-bold uppercase tracking-wider">
                            <i data-lucide="{{ $nodeIcon }}" class="w-3.5 h-3.5"></i>
                            <span>{{ $isBoss ? 'Capstone • Node 7' : 'Node ' . $node->node_number }}</span>
                        </span>
                        <span class="font-display text-xs font-bold text-amber-400">+{{ $node->xp_reward }} XP</span>
                    </div>
                    <div class="font-display font-bold text-base mt-1">{{ $node->title }}</div>
                    <div class="mt-2 flex items-center justify-between text-xs">
                        <span class="text-slate-400">
                            @if($node->prerequisites->isEmpty())
                                Node Awal (Terbuka)
                            @else
                                Syarat: Node {{ $node->prerequisites->pluck('node_number')->implode(' & ') }}
                            @endif
                        </span>
                        <span class="font-semibold">{{ $node->user_status }}</span>
                    </div>
                </button>
            </div>
        @endforeach
    </div>

    <!-- Alpine.js Quest Detail Modal / Drawer -->
    <div x-show="selectedNode !== null"
         x-transition.opacity.duration.150ms
         style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div @click.outside="closeModal()"
             class="w-full max-w-xl max-h-[90vh] overflow-y-auto bg-slate-900 border border-slate-700 rounded-2xl p-6 shadow-2xl space-y-5">
            <template x-if="selectedNode">
                <div class="space-y-5">
                    <!-- Modal Header -->
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-950 border border-slate-800 font-display text-xs font-bold text-slate-300"
                                      x-text="selectedNode.node_number === 7 ? 'CAPSTONE • NODE 7' : 'NODE ' + selectedNode.node_number"></span>
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-400/15 border border-amber-400/30 font-display text-xs font-bold text-amber-400"
                                      x-text="'+' + selectedNode.xp_reward + ' XP'"></span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold"
                                      :class="{
                                        'bg-slate-800 text-slate-400': selectedNode.user_status === 'LOCKED',
                                        'bg-cyan-400/15 text-cyan-300': selectedNode.user_status === 'UNLOCKED',
                                        'bg-amber-400/15 text-amber-300': selectedNode.user_status === 'PENDING',
                                        'bg-red-500/20 text-red-300': selectedNode.user_status === 'REJECTED',
                                        'bg-emerald-500/20 text-emerald-300': selectedNode.user_status === 'APPROVED'
                                      }"
                                      x-text="selectedNode.user_status"></span>
                            </div>
                            <h2 class="font-display font-bold text-2xl text-slate-50 mt-2" x-text="selectedNode.title"></h2>
                        </div>

                        <button type="button" @click="closeModal()"
                                aria-label="Tutup modal quest"
                                class="p-2 rounded-xl bg-slate-950 border border-slate-800 text-slate-400 hover:text-white transition cursor-pointer">
                            ✕
                        </button>
                    </div>

                    <!-- Description & Quest Prompt -->
                    <p class="text-sm text-slate-300 leading-relaxed" x-text="selectedNode.description"></p>

                    <div class="bg-slate-950/90 border border-slate-800 rounded-xl p-4 space-y-1.5">
                        <div class="text-xs font-bold uppercase tracking-wider {{ $accentText }}">1. Instruksi Misi Nyata</div>
                        <p class="text-sm text-slate-100 leading-relaxed" x-text="selectedNode.quest_prompt"></p>
                    </div>

                    <!-- Syarat Bukti & Prasyarat -->
                    <div class="bg-slate-950/60 border border-slate-800/80 rounded-xl p-4 space-y-2.5">
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-400">2. Syarat Bukti &amp; Prasyarat</div>
                        <p class="text-xs text-slate-300">
                            Kirimkan catatan praktik (min. 10 karakter) dan/atau foto bukti nyata (JPG/PNG/WebP, maks. 2MB). Dibutuhkan <strong class="text-slate-100">2 Approve</strong> komunitas di Guild Hall untuk lulus.
                        </p>
                        <template x-if="selectedNode.prerequisites.length > 0">
                            <div class="flex flex-wrap gap-2 pt-1">
                                <template x-for="prereq in selectedNode.prerequisites" :key="prereq.node_number">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium border"
                                          :class="prereq.is_missing
                                            ? 'bg-red-950/40 border-red-500/40 text-red-300'
                                            : 'bg-emerald-950/40 border-emerald-500/40 text-emerald-300'"
                                          x-text="(prereq.is_missing ? '🔒 ' : '✓ ') + 'Node ' + prereq.node_number + ': ' + prereq.title">
                                    </span>
                                </template>
                            </div>
                        </template>
                    </div>

                    <!-- LOCKED Notice -->
                    <template x-if="selectedNode.user_status === 'LOCKED'">
                        <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 text-sm text-slate-400">
                            Quest ini masih terkunci. Selesaikan dan dapatkan validasi lulus pada semua Node prasyarat terlebih dahulu.
                        </div>
                    </template>

                    <!-- REJECTED Feedback Box -->
                    <template x-if="selectedNode.user_status === 'REJECTED' && selectedNode.submission">
                        <div class="p-4 rounded-xl bg-red-950/50 border border-red-500/40 space-y-2">
                            <div class="text-xs font-bold uppercase tracking-wider text-red-300">
                                Catatan Revisi dari Reviewer — Silakan Kirim Ulang
                            </div>
                            <template x-for="rev in selectedNode.submission.reviews" :key="rev.id">
                                <div class="text-xs bg-slate-950/70 border border-red-500/20 rounded-lg p-2.5 text-red-100">
                                    <span class="font-semibold" x-text="rev.reviewer_name + ' (' + rev.decision + '): '"></span>
                                    <span x-text="rev.feedback"></span>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- Submission Form (UNLOCKED or REJECTED) -->
                    <template x-if="selectedNode.user_status === 'UNLOCKED' || selectedNode.user_status === 'REJECTED'">
                        <form method="POST"
                              :action="selectedNode.submit_url"
                              enctype="multipart/form-data"
                              x-data="{ submitting: false }"
                              @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
                              class="space-y-4 pt-2 border-t border-slate-800">
                            @csrf
                            <div>
                                <label class="block text-sm font-semibold text-slate-200 mb-1.5">
                                    Ceritakan Bukti Praktik Nyatamu
                                </label>
                                <textarea name="proof_text"
                                          rows="3"
                                          placeholder="Jelaskan apa yang sudah kamu lakukan, angka/hasilnya, atau pengalamanmu menjalankan quest ini (min. 10 karakter)..."
                                          class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 text-slate-100 px-3.5 py-2.5 text-sm outline-none"></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                                    3. Upload Foto Bukti (Opsional, JPG/PNG/WebP maks. 2MB)
                                </label>
                                <label for="proof_image_input"
                                       class="flex flex-col items-center justify-center gap-1.5 p-5 rounded-2xl border-2 border-dashed border-slate-700 hover:border-cyan-400/60 bg-slate-950/70 text-center transition cursor-pointer">
                                    <span class="text-xs font-semibold text-slate-200">Klik untuk memilih gambar bukti</span>
                                    <span class="text-[11px] text-slate-500" x-text="imageName ? 'Terpilih: ' + imageName : 'Format JPG, PNG, atau WebP (maks. 2MB)'"></span>
                                    <input id="proof_image_input"
                                           type="file"
                                           name="proof_image"
                                           accept="image/jpeg,image/png,image/webp"
                                           @change="handleImageChange($event)"
                                           class="sr-only" />
                                </label>

                                <template x-if="imagePreview">
                                    <div class="mt-3 p-3 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between gap-3">
                                        <img :src="imagePreview" alt="Preview bukti" class="h-24 w-24 rounded-lg border border-slate-700 object-cover shrink-0">
                                        <div class="min-w-0 flex-1">
                                            <div class="text-xs font-semibold text-slate-200 truncate" x-text="imageName"></div>
                                            <button type="button" @click="clearImage()"
                                                    class="mt-1 text-xs text-rose-400 hover:text-rose-300 font-semibold cursor-pointer">
                                                Hapus foto terpilih
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <button type="submit"
                                    :disabled="submitting"
                                    class="w-full py-3 rounded-xl bg-gradient-to-r from-cyan-400 to-emerald-400 hover:opacity-95 text-slate-950 font-display font-bold text-sm shadow-lg shadow-cyan-500/20 transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-text="submitting ? 'Mengirim Bukti...' : (selectedNode.user_status === 'REJECTED' ? 'Kirim Ulang Bukti Quest' : 'Kirim Bukti ke Guild Hall')"></span>
                            </button>
                        </form>
                    </template>

                    <!-- PENDING / APPROVED Proof Display -->
                    <template x-if="(selectedNode.user_status === 'PENDING' || selectedNode.user_status === 'APPROVED') && selectedNode.submission">
                        <div class="space-y-3 pt-2 border-t border-slate-800">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Bukti Terkirim</span>
                                <template x-if="selectedNode.user_status === 'PENDING'">
                                    <span class="text-xs font-semibold text-amber-400"
                                          x-text="'Konsensus: ' + selectedNode.approve_count + '/2 Approve • ' + selectedNode.reject_count + '/2 Reject'"></span>
                                </template>
                                <template x-if="selectedNode.user_status === 'APPROVED'">
                                    <span class="text-xs font-semibold text-emerald-400">✓ Quest Lulus &amp; XP Diterima</span>
                                </template>
                            </div>

                            <template x-if="selectedNode.submission.proof_text">
                                <div class="p-3.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-slate-200 whitespace-pre-line"
                                     x-text="selectedNode.submission.proof_text"></div>
                            </template>

                            <template x-if="selectedNode.submission.proof_image_url">
                                <img :src="selectedNode.submission.proof_image_url" alt="Bukti quest"
                                     class="max-h-56 rounded-xl border border-slate-800 object-cover">
                            </template>

                            <template x-if="selectedNode.submission.reviews.length > 0">
                                <div class="space-y-2">
                                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Feedback Komunitas</div>
                                    <template x-for="rev in selectedNode.submission.reviews" :key="rev.id">
                                        <div class="text-xs p-3 rounded-xl bg-slate-950 border border-slate-800 text-slate-300">
                                            <span class="font-bold"
                                                  :class="rev.decision === 'approve' ? 'text-emerald-400' : 'text-red-400'"
                                                  x-text="rev.reviewer_name + ' • ' + rev.decision.toUpperCase()"></span>
                                            <p class="mt-1 text-slate-300" x-text="rev.feedback"></p>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    <!-- Alpine.js Skill Tree Mastery Celebration Modal -->
    @if($isTreeMastered)
        <div x-show="showCelebrationModal"
             x-transition.opacity.duration.200ms
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-sm">
            <div @click.outside="showCelebrationModal = false"
                 class="w-full max-w-lg bg-slate-900 border-2 border-emerald-400/70 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-emerald-500/20 text-center space-y-5">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-amber-400 via-emerald-400 to-cyan-400 text-slate-950 flex items-center justify-center shadow-lg shadow-emerald-500/30">
                    <i data-lucide="trophy" class="w-8 h-8"></i>
                </div>

                <div class="space-y-2">
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-400/15 border border-emerald-400/40 text-xs font-bold uppercase tracking-wider text-emerald-300">
                        Skill Tree Mastered (7/7)
                    </div>
                    <h2 class="font-display font-bold text-2xl sm:text-3xl text-slate-50">
                        Capstone Quest Ditaklukkan!
                    </h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Kamu telah menyelesaikan seluruh 7 misi pada <strong class="text-slate-50">{{ $activeTree->title }}</strong> dan membuka gelar <strong class="{{ $accentText }}">Master {{ $activeTree->class_name }}</strong>.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ route('profile.certificate', $activeTree->slug) }}"
                       class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-emerald-400 to-cyan-400 text-slate-950 font-display font-bold text-sm shadow-lg shadow-emerald-500/25 hover:opacity-95 transition">
                        <span>Buka Sertifikat Digital</span>
                    </a>
                    <a href="{{ route('profile.rpg') }}"
                       class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-700 text-slate-100 font-semibold text-sm transition">
                        <span>Lihat Badge Profil</span>
                    </a>
                </div>

                @if($nextIncompleteTree)
                    <div class="pt-2 border-t border-slate-800">
                        <a href="{{ route('skill-trees.show', $nextIncompleteTree->slug) }}"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-400 hover:text-cyan-300 transition">
                            <span>Lanjutkan ke Skill Tree berikutnya: {{ $nextIncompleteTree->title }} &rarr;</span>
                        </a>
                    </div>
                @endif

                <button type="button"
                        @click="showCelebrationModal = false"
                        class="text-xs text-slate-500 hover:text-slate-300 cursor-pointer">
                    Tutup Jendela Ini
                </button>
            </div>
        </div>
    @endif
</div>
@endsection
