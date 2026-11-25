@extends('layouts.app')

@section('title', 'Profil RPG & Leaderboard — Habitree')

@section('content')
@php
    $classTheme = match($user->primary_class) {
        'The Strategist' => [
            'avatar' => 'from-amber-400 to-orange-400 ring-amber-400/70 shadow-amber-500/25',
            'badge' => 'bg-amber-400/15 border-amber-400/40 text-amber-300',
            'bar' => 'from-amber-400 to-yellow-300',
            'border' => 'border-amber-400/30',
        ],
        'The Vitality' => [
            'avatar' => 'from-cyan-400 to-sky-400 ring-cyan-400/70 shadow-cyan-500/25',
            'badge' => 'bg-cyan-400/15 border-cyan-400/40 text-cyan-300',
            'bar' => 'from-cyan-400 to-teal-300',
            'border' => 'border-cyan-400/30',
        ],
        'The Guardian' => [
            'avatar' => 'from-emerald-400 to-teal-400 ring-emerald-400/70 shadow-emerald-500/25',
            'badge' => 'bg-emerald-400/15 border-emerald-400/40 text-emerald-300',
            'bar' => 'from-emerald-400 to-lime-300',
            'border' => 'border-emerald-400/30',
        ],
        default => [
            'avatar' => 'from-cyan-400 to-emerald-400 ring-cyan-400/50 shadow-cyan-500/20',
            'badge' => 'bg-slate-800 border-slate-700 text-slate-300',
            'bar' => 'from-cyan-400 to-emerald-400',
            'border' => 'border-slate-800',
        ],
    };

    $approvedQuestCount = $questLogs->where('status', 'approved')->count();
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <!-- Character Sheet Card -->
    <div class="bg-slate-900/80 backdrop-blur-md border {{ $classTheme['border'] }} rounded-2xl p-6 space-y-6 shadow-xl">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br {{ $classTheme['avatar'] }} ring-2 text-slate-950 font-display font-bold text-2xl flex items-center justify-center shadow-lg shrink-0">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="font-display font-bold text-2xl text-slate-50">{{ $user->name }}</h1>
                        <span class="px-2.5 py-0.5 rounded-full border text-xs font-bold {{ $classTheme['badge'] }}">
                            {{ $user->primary_class ?? 'Novice Explorer' }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-400 mt-0.5">{{ $user->email }}</p>
                </div>
            </div>

            <!-- XP Level Progress -->
            <div class="w-full lg:w-80 bg-slate-950/80 border border-slate-800 rounded-2xl p-4 space-y-2">
                <div class="flex items-center justify-between text-xs font-semibold">
                    <span class="text-slate-300">Level <strong class="font-display text-amber-400">{{ $xpProgress['level'] }}</strong> &rarr; Lv. {{ $xpProgress['level'] + 1 }}</span>
                    <span class="font-display text-cyan-400">{{ $xpProgress['xp_into_level'] }} / {{ $xpProgress['xp_needed'] }} XP</span>
                </div>
                <div class="w-full h-2.5 bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r {{ $classTheme['bar'] }} rounded-full transition-all duration-300" style="width: {{ $xpProgress['percentage'] }}%"></div>
                </div>
                <div class="text-[11px] text-slate-500 text-right">
                    Target Level Berikutnya: {{ number_format($xpProgress['next_level_xp']) }} XP
                </div>
            </div>
        </div>

        <!-- Ringkasan Statistik Karakter -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-slate-800">
            <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-4 flex items-center justify-between">
                <div>
                    <div class="text-xs text-slate-400">Total XP</div>
                    <div class="font-display font-bold text-2xl text-amber-400 mt-0.5">{{ number_format($xpProgress['current_xp']) }}</div>
                </div>
                <i data-lucide="sparkles" class="w-6 h-6 text-amber-400/70"></i>
            </div>
            <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-4 flex items-center justify-between">
                <div>
                    <div class="text-xs text-slate-400">Quest Selesai</div>
                    <div class="font-display font-bold text-2xl text-cyan-400 mt-0.5">{{ $approvedQuestCount }}</div>
                </div>
                <i data-lucide="check-circle-2" class="w-6 h-6 text-cyan-400/70"></i>
            </div>
            <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-4 flex items-center justify-between">
                <div>
                    <div class="text-xs text-slate-400">Review Diberikan</div>
                    <div class="font-display font-bold text-2xl text-emerald-400 mt-0.5">{{ $reviewsGivenCount }}</div>
                </div>
                <i data-lucide="shield-check" class="w-6 h-6 text-emerald-400/70"></i>
            </div>
        </div>
    </div>

    <!-- 3 Badge Mastery Showcase -->
    <div class="space-y-3">
        <h2 class="font-display font-bold text-xl text-slate-50">Lencana Mastery (3 Skill Tree)</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($skillTrees as $tree)
                @php
                    $done = $treeProgress[$tree->id] ?? 0;
                    $totalNodes = max(1, $tree->nodes_count);
                    $isMastered = in_array($tree->slug, $completedSlugs, true);
                    $accentBorder = match($tree->accent_color) {
                        'amber' => $isMastered ? 'border-amber-400 bg-amber-950/25 shadow-lg shadow-amber-500/15' : 'border-slate-800 bg-slate-900/60 opacity-75',
                        'cyan' => $isMastered ? 'border-cyan-400 bg-cyan-950/25 shadow-lg shadow-cyan-500/15' : 'border-slate-800 bg-slate-900/60 opacity-75',
                        'emerald' => $isMastered ? 'border-emerald-400 bg-emerald-950/25 shadow-lg shadow-emerald-500/15' : 'border-slate-800 bg-slate-900/60 opacity-75',
                        default => 'border-slate-800 bg-slate-900/60',
                    };
                    $accentText = match($tree->accent_color) {
                        'amber' => 'text-amber-400',
                        'cyan' => 'text-cyan-400',
                        'emerald' => 'text-emerald-400',
                        default => 'text-cyan-400',
                    };
                @endphp
                <div class="rounded-2xl border p-5 {{ $accentBorder }} backdrop-blur-md flex flex-col justify-between gap-4 transition">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider {{ $accentText }}">{{ $tree->class_name }} Badge</div>
                            <div class="font-display font-bold text-base text-slate-100 mt-0.5">{{ $tree->title }}</div>
                            <div class="text-xs mt-2 {{ $isMastered ? 'text-emerald-400 font-semibold' : 'text-slate-400' }}">
                                {{ $isMastered ? '✓ Badge Terbuka (7/7 Tamat)' : "Progres: {$done} / {$totalNodes} Node" }}
                            </div>
                        </div>
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center border shrink-0 {{ $isMastered ? 'bg-emerald-500/20 border-emerald-400 text-emerald-300 shadow-lg shadow-emerald-500/20' : 'bg-slate-950 border-slate-800 text-slate-600' }}">
                            <i data-lucide="{{ $isMastered ? 'award' : 'lock' }}" class="w-6 h-6"></i>
                        </div>
                    </div>

                    @if($isMastered)
                        <a href="{{ route('profile.certificate', $tree->slug) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-slate-950 hover:bg-slate-800 border border-emerald-400/50 text-emerald-300 font-display font-bold text-xs transition">
                            <i data-lucide="scroll-text" class="w-4 h-4"></i>
                            <span>Lihat Sertifikat</span>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Grid: Quest Log & Top 10 Leaderboard -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Quest Log (7 cols) -->
        <div class="lg:col-span-7 bg-slate-900/80 backdrop-blur-md border border-slate-800 rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display font-bold text-xl text-slate-50">Quest Log</h2>
                <span class="text-xs text-slate-400">{{ $questLogs->count() }} riwayat kiriman</span>
            </div>

            @if($questLogs->isEmpty())
                <div class="p-6 rounded-xl bg-slate-950 border border-slate-800 text-center text-sm text-slate-400">
                    Belum ada quest yang dikumpulkan. Mulai dari Node 1 di Skill Tree!
                </div>
            @else
                <div class="space-y-3 max-h-[520px] overflow-y-auto pr-1">
                    @foreach($questLogs as $log)
                        @php
                            $statusPill = match($log->status) {
                                'approved' => 'bg-emerald-500/15 border-emerald-500/40 text-emerald-300',
                                'pending' => 'bg-amber-500/15 border-amber-500/40 text-amber-300',
                                'rejected' => 'bg-rose-500/15 border-rose-500/40 text-rose-300',
                                default => 'bg-slate-800 border-slate-700 text-slate-300',
                            };
                        @endphp
                        <div class="p-4 rounded-xl bg-slate-950/90 border border-slate-800 space-y-2">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="text-[11px] font-semibold text-slate-400">
                                        {{ $log->node->skillTree->title ?? '-' }} &bull; Node {{ $log->node->node_number ?? '-' }}
                                    </div>
                                    <div class="font-display font-bold text-sm text-slate-100">{{ $log->node->title ?? '-' }}</div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full border text-[11px] font-bold uppercase {{ $statusPill }}">
                                    {{ $log->status }}
                                </span>
                            </div>

                            @if($log->proof_text)
                                <p class="text-xs text-slate-300 line-clamp-2">{{ $log->proof_text }}</p>
                            @endif

                            @if($log->peerReviews->isNotEmpty())
                                <div class="pt-2 border-t border-slate-800/80 space-y-1">
                                    @foreach($log->peerReviews as $rev)
                                        <div class="text-[11px] text-slate-400">
                                            <span class="{{ $rev->decision === 'approve' ? 'text-emerald-400' : 'text-rose-400' }} font-semibold">
                                                {{ $rev->reviewer->name ?? 'Reviewer' }} ({{ $rev->decision }}):
                                            </span>
                                            {{ $rev->feedback }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Top 10 XP Leaderboard (5 cols) -->
        <div class="lg:col-span-5 bg-slate-900/80 backdrop-blur-md border border-slate-800 rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display font-bold text-xl text-slate-50">Leaderboard Top 10</h2>
                <i data-lucide="trophy" class="w-5 h-5 text-amber-400"></i>
            </div>

            <div class="space-y-2.5">
                @foreach($leaderboard as $index => $player)
                    @php
                        $rank = $index + 1;
                        $isMe = $player->id === $user->id;
                        $rankStyle = match($rank) {
                            1 => 'bg-gradient-to-br from-amber-300 to-amber-500 text-slate-950 shadow-md shadow-amber-500/30',
                            2 => 'bg-gradient-to-br from-slate-200 to-slate-400 text-slate-950',
                            3 => 'bg-gradient-to-br from-amber-600 to-orange-700 text-amber-100',
                            default => 'bg-slate-800 text-slate-300',
                        };
                        $rowBorder = $isMe
                            ? 'bg-cyan-500/10 border-cyan-400/70 shadow-md shadow-cyan-500/10'
                            : ($rank === 1 ? 'bg-amber-500/5 border-amber-400/30' : 'bg-slate-950/90 border-slate-800');
                    @endphp
                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl border {{ $rowBorder }} transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-7 h-7 rounded-lg font-display font-bold text-xs flex items-center justify-center shrink-0 {{ $rankStyle }}">
                                #{{ $rank }}
                            </span>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-slate-100 truncate">
                                    {{ $player->name }}
                                    @if($isMe)
                                        <span class="text-[10px] font-bold text-cyan-400 ml-1">(Kamu)</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-400 truncate">
                                    {{ $player->primary_class ?? 'Novice Explorer' }} &bull; Lv. {{ $player->level }}
                                </div>
                            </div>
                        </div>
                        <div class="font-display font-bold text-sm {{ $rank <= 3 ? 'text-amber-300' : 'text-amber-400' }} shrink-0">
                            {{ number_format($player->xp) }} XP
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
