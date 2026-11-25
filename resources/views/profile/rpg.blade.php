@extends('layouts.app')

@section('title', 'Profil RPG & Leaderboard — Habitree')

@section('content')
@php
    $classTheme = match($user->primary_class) {
        'The Strategist' => [
            'avatar' => 'from-amber-400 to-orange-500 ring-amber-400 shadow-[0_0_30px_-4px_rgba(251,191,36,0.65)]',
            'badge' => 'bg-amber-400/15 border-amber-400/40 text-amber-300',
            'bar' => 'bg-amber-400 shadow-[0_0_10px_rgba(251,191,36,0.7)]',
            'cardBorder' => 'border-amber-500/30',
        ],
        'The Vitality' => [
            'avatar' => 'from-cyan-400 to-sky-500 ring-cyan-400 shadow-[0_0_30px_-4px_rgba(34,211,238,0.65)]',
            'badge' => 'bg-cyan-400/15 border-cyan-400/40 text-cyan-300',
            'bar' => 'bg-cyan-400 shadow-[0_0_10px_rgba(34,211,238,0.7)]',
            'cardBorder' => 'border-cyan-500/30',
        ],
        'The Guardian' => [
            'avatar' => 'from-emerald-400 to-teal-500 ring-emerald-400 shadow-[0_0_30px_-4px_rgba(52,211,153,0.65)]',
            'badge' => 'bg-emerald-400/15 border-emerald-400/40 text-emerald-300',
            'bar' => 'bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.7)]',
            'cardBorder' => 'border-emerald-500/30',
        ],
        default => [
            'avatar' => 'from-cyan-400 to-emerald-400 ring-cyan-400/70 shadow-[0_0_25px_-5px_rgba(34,211,238,0.45)]',
            'badge' => 'bg-slate-800 border-slate-700 text-slate-300',
            'bar' => 'bg-cyan-400 shadow-[0_0_10px_rgba(34,211,238,0.7)]',
            'cardBorder' => 'border-white/[0.08]',
        ],
    };

    $totalNodesCount = max(1, $skillTrees->sum('nodes_count'));
    $approvedQuestCount = $questLogs->where('status', 'approved')->count();
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <!-- 1. Character Sheet Card -->
    <div class="bg-slate-900/70 backdrop-blur-md border {{ $classTheme['cardBorder'] }} rounded-2xl p-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <!-- Kiri: Avatar Besar + Identitas + Level & Progress Bar Lebar -->
            <div class="lg:col-span-7 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br {{ $classTheme['avatar'] }} ring-2 ring-offset-4 ring-offset-[#0B1120] text-slate-950 font-display font-bold text-3xl flex items-center justify-center shrink-0">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>

                <div class="flex-1 w-full space-y-2.5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="font-display font-bold text-2xl sm:text-3xl text-white tracking-tight">{{ $user->name }}</h1>
                        <span class="px-3 py-0.5 rounded-full border text-xs font-bold {{ $classTheme['badge'] }}">
                            {{ $user->primary_class ?? 'Novice Explorer' }}
                        </span>
                    </div>

                    <div class="flex items-baseline justify-between gap-2 pt-1">
                        <div class="flex items-baseline gap-2">
                            <span class="font-display font-bold text-xl text-amber-400">Lv. {{ $xpProgress['level'] }}</span>
                            <span class="text-xs text-slate-400">menuju Lv. {{ $xpProgress['level'] + 1 }}</span>
                        </div>
                        <span class="font-display text-xs font-semibold text-slate-200">
                            {{ number_format($xpProgress['current_xp']) }} / {{ number_format($xpProgress['next_level_xp']) }} XP
                        </span>
                    </div>

                    <div class="w-full h-2.5 bg-slate-800/90 rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $classTheme['bar'] }} transition-all duration-500" style="width: {{ $xpProgress['percentage'] }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Kanan: 3 Kartu Statistik Mini -->
            <div class="lg:col-span-5 grid grid-cols-3 gap-3">
                <div class="bg-[#0B1120]/80 border border-white/[0.06] rounded-xl p-3.5 text-center space-y-1">
                    <div class="text-[11px] font-medium text-slate-400">Total XP</div>
                    <div class="font-display font-bold text-xl sm:text-2xl text-amber-400">{{ number_format($xpProgress['current_xp']) }}</div>
                </div>
                <div class="bg-[#0B1120]/80 border border-white/[0.06] rounded-xl p-3.5 text-center space-y-1">
                    <div class="text-[11px] font-medium text-slate-400">Misi Selesai</div>
                    <div class="font-display font-bold text-xl sm:text-2xl text-cyan-400">{{ $approvedQuestCount }}/{{ $totalNodesCount }}</div>
                </div>
                <div class="bg-[#0B1120]/80 border border-white/[0.06] rounded-xl p-3.5 text-center space-y-1">
                    <div class="text-[11px] font-medium text-slate-400">Review Diberikan</div>
                    <div class="font-display font-bold text-xl sm:text-2xl text-emerald-400">{{ $reviewsGivenCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Etalase 3 Badge Mastery -->
    <div class="space-y-3">
        <h2 class="font-display font-bold text-xl text-white">Etalase Badge Mastery</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($skillTrees as $tree)
                @php
                    $done = $treeProgress[$tree->id] ?? 0;
                    $totalNodes = max(1, $tree->nodes_count);
                    $pct = (int) min(100, round(($done / $totalNodes) * 100));
                    $isMastered = in_array($tree->slug, $completedSlugs, true);

                    $badgeStyle = match($tree->accent_color) {
                        'amber' => [
                            'card' => $isMastered ? 'border-amber-400/70 bg-amber-500/[0.08] shadow-[0_0_30px_-5px_rgba(251,191,36,0.3)]' : 'border-white/[0.06] bg-slate-900/60',
                            'text' => 'text-amber-400',
                            'iconBg' => $isMastered ? 'bg-amber-400/20 border-amber-400/50 text-amber-300' : 'bg-slate-950 border-white/[0.06] text-slate-600',
                            'bar' => 'bg-amber-400',
                            'pill' => 'bg-amber-400/15 border-amber-400/40 text-amber-300',
                        ],
                        'cyan' => [
                            'card' => $isMastered ? 'border-cyan-400/70 bg-cyan-500/[0.08] shadow-[0_0_30px_-5px_rgba(34,211,238,0.3)]' : 'border-white/[0.06] bg-slate-900/60',
                            'text' => 'text-cyan-400',
                            'iconBg' => $isMastered ? 'bg-cyan-400/20 border-cyan-400/50 text-cyan-300' : 'bg-slate-950 border-white/[0.06] text-slate-600',
                            'bar' => 'bg-cyan-400',
                            'pill' => 'bg-cyan-400/15 border-cyan-400/40 text-cyan-300',
                        ],
                        'emerald' => [
                            'card' => $isMastered ? 'border-emerald-400/70 bg-emerald-500/[0.08] shadow-[0_0_30px_-5px_rgba(52,211,153,0.3)]' : 'border-white/[0.06] bg-slate-900/60',
                            'text' => 'text-emerald-400',
                            'iconBg' => $isMastered ? 'bg-emerald-400/20 border-emerald-400/50 text-emerald-300' : 'bg-slate-950 border-white/[0.06] text-slate-600',
                            'bar' => 'bg-emerald-400',
                            'pill' => 'bg-emerald-400/15 border-emerald-400/40 text-emerald-300',
                        ],
                        default => [
                            'card' => 'border-white/[0.06] bg-slate-900/60',
                            'text' => 'text-cyan-400',
                            'iconBg' => 'bg-slate-950 border-white/[0.06] text-slate-600',
                            'bar' => 'bg-cyan-400',
                            'pill' => 'bg-cyan-400/15 border-cyan-400/40 text-cyan-300',
                        ],
                    };
                @endphp
                <div class="rounded-2xl border p-5 backdrop-blur-md flex flex-col justify-between gap-4 transition {{ $badgeStyle['card'] }}">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider {{ $badgeStyle['text'] }}">{{ $tree->class_name }}</div>
                            <div class="font-display font-bold text-base text-white mt-0.5">{{ $tree->title }}</div>
                            @if($isMastered)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full border text-[10px] font-bold tracking-wider mt-2 {{ $badgeStyle['pill'] }}">
                                    MASTERED
                                </span>
                            @endif
                        </div>
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center border shrink-0 {{ $badgeStyle['iconBg'] }}">
                            <i data-lucide="{{ $isMastered ? 'award' : 'lock' }}" class="w-6 h-6"></i>
                        </div>
                    </div>

                    @if($isMastered)
                        <a href="{{ route('profile.certificate', $tree->slug) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-950/80 hover:bg-slate-900 border border-white/15 text-white font-display font-bold text-xs transition">
                            <i data-lucide="scroll-text" class="w-4 h-4 {{ $badgeStyle['text'] }}"></i>
                            <span>Lihat Sertifikat</span>
                        </a>
                    @else
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs text-slate-400">
                                <span>Progres Mastery</span>
                                <span class="font-display font-bold text-slate-200">{{ $done }}/{{ $totalNodes }}</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full rounded-full {{ $badgeStyle['bar'] }} transition-all duration-500" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- 3. Grid Bawah (2 Kolom): Quest Log Timeline & Leaderboard Top 10 -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Kiri: Riwayat Quest Log (Timeline Vertikal) -->
        <div class="lg:col-span-7 bg-slate-900/70 backdrop-blur-md border border-white/[0.08] rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display font-bold text-xl text-white">Riwayat Quest Log</h2>
                <span class="text-xs text-slate-400">{{ $questLogs->count() }} catatan misi</span>
            </div>

            @if($questLogs->isEmpty())
                <div class="p-6 rounded-xl bg-slate-950/70 border border-white/[0.06] text-center text-sm text-slate-400">
                    Belum ada misi yang dikumpulkan. Mulai dari Node 1 di Skill Tree!
                </div>
            @else
                <div class="max-h-[540px] overflow-y-auto pr-2">
                    <div class="relative pl-6 border-l-2 border-slate-800 space-y-4 ml-2">
                        @foreach($questLogs as $log)
                            @php
                                $dotColor = match($log->status) {
                                    'approved' => 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.8)]',
                                    'pending' => 'bg-amber-400',
                                    'rejected' => 'bg-rose-500',
                                    default => 'bg-slate-600',
                                };
                                $statusPill = match($log->status) {
                                    'approved' => 'bg-emerald-500/15 border-emerald-500/30 text-emerald-300',
                                    'pending' => 'bg-amber-500/15 border-amber-500/30 text-amber-300',
                                    'rejected' => 'bg-rose-500/15 border-rose-500/30 text-rose-300',
                                    default => 'bg-slate-800 border-slate-700 text-slate-300',
                                };
                            @endphp
                            <div class="relative">
                                <span class="absolute -left-[31px] top-4 w-3 h-3 rounded-full ring-4 ring-[#0B1120] {{ $dotColor }}"></span>
                                <div class="p-4 rounded-xl bg-slate-950/70 border border-white/[0.06] space-y-2">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <div class="text-[11px] font-semibold text-slate-400">
                                                {{ $log->node->skillTree->title ?? '-' }} &bull; Node {{ $log->node->node_number ?? '-' }}
                                            </div>
                                            <div class="font-display font-bold text-sm text-white">{{ $log->node->title ?? '-' }}</div>
                                        </div>
                                        <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold uppercase shrink-0 {{ $statusPill }}">
                                            {{ $log->status }}
                                        </span>
                                    </div>

                                    @if($log->proof_text)
                                        <p class="text-xs text-slate-300 line-clamp-2">{{ $log->proof_text }}</p>
                                    @endif

                                    @if($log->peerReviews->isNotEmpty())
                                        <div class="pt-2 border-t border-white/[0.06] space-y-1.5">
                                            @foreach($log->peerReviews as $rev)
                                                <div class="text-[11px] text-slate-300 bg-slate-900/70 rounded-lg px-2.5 py-1.5 border border-white/[0.04]">
                                                    <span class="{{ $rev->decision === 'approve' ? 'text-emerald-400' : 'text-rose-400' }} font-semibold">
                                                        {{ $rev->reviewer->name ?? 'Reviewer' }}:
                                                    </span>
                                                    {{ $rev->feedback }}
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Kanan: Leaderboard Top 10 -->
        <div class="lg:col-span-5 bg-slate-900/70 backdrop-blur-md border border-white/[0.08] rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display font-bold text-xl text-white">Leaderboard Top 10</h2>
                <i data-lucide="trophy" class="w-5 h-5 text-amber-400"></i>
            </div>

            <div class="space-y-2.5">
                @foreach($leaderboard as $index => $player)
                    @php
                        $rank = $index + 1;
                        $isMe = $player->id === $user->id;
                        $crownColor = match($rank) {
                            1 => 'text-amber-400 bg-amber-400/15 border-amber-400/40',
                            2 => 'text-slate-200 bg-slate-300/15 border-slate-300/40',
                            3 => 'text-orange-400 bg-orange-500/15 border-orange-500/40',
                            default => 'text-slate-400 bg-slate-800/80 border-white/[0.06]',
                        };
                        $rowBorder = $isMe
                            ? 'bg-cyan-500/10 border-cyan-400/70 shadow-[0_0_20px_-6px_rgba(34,211,238,0.4)]'
                            : ($rank <= 3 ? 'bg-slate-950/80 border-white/10' : 'bg-slate-950/60 border-white/[0.05]');
                    @endphp
                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl border {{ $rowBorder }} transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg border font-display font-bold text-xs flex items-center justify-center shrink-0 {{ $crownColor }}"
                                  title="Peringkat #{{ $rank }}">
                                @if($rank <= 3)
                                    <i data-lucide="crown" class="w-4 h-4"></i>
                                @else
                                    #{{ $rank }}
                                @endif
                            </span>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-white truncate">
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
                        <div class="font-display font-bold text-sm {{ $rank === 1 ? 'text-amber-300' : 'text-amber-400' }} shrink-0">
                            {{ number_format($player->xp) }} XP
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
