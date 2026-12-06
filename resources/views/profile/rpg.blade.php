@extends('layouts.app')

@section('title', 'Jurnal & Sertifikat — Habitree')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <!-- Profile Summary Header -->
    <div class="bg-white border border-[#E5DDD0] rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <img src="{{ asset($checkinSummary['mascot_image']) }}"
                 alt="Maskot Habitree"
                 class="w-16 h-16 rounded-2xl object-cover border border-[#E5DDD0] bg-[#ECFDF5] shrink-0">
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#DCFCE7] text-[#15803D] text-[11px] font-bold">
                    {{ $user->focusLabel() }}
                </div>
                <h1 class="font-bold text-2xl text-[#1C1917] mt-1">{{ $user->name }}</h1>
                <p class="text-xs text-[#57534E]">{{ $user->email }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <div class="px-3.5 py-2 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] text-center">
                <div class="text-sm font-bold text-[#15803D]">{{ number_format((int) $user->xp) }}</div>
                <div class="text-[10px] font-semibold text-[#57534E]">Poin Tumbuh</div>
            </div>
            <div class="px-3.5 py-2 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] text-center">
                <div class="text-sm font-bold text-[#C2410C]">{{ $checkinSummary['streak_days'] }} Hari</div>
                <div class="text-[10px] font-semibold text-[#57534E]">Streak Check-in</div>
            </div>
            <div class="px-3.5 py-2 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] text-center">
                <div class="text-sm font-bold text-[#1C1917]">{{ $reviewsGivenCount }}</div>
                <div class="text-[10px] font-semibold text-[#57534E]">Apresiasi</div>
            </div>
            <a href="{{ route('profile.edit') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-[#F4EFE6] hover:bg-[#E5DDD0]/70 text-xs font-bold text-[#1C1917] transition">
                <i data-lucide="settings" class="w-4 h-4"></i>
                <span>Edit Akun</span>
            </a>
        </div>
    </div>

    <!-- 3 Topic Progress & Digital Certificates -->
    <div>
        <h2 class="font-bold text-lg text-[#1C1917] mb-3">Progres Jalur Tumbuh &amp; Sertifikat</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($skillTrees as $tree)
                @php
                    $done = $treeProgress[$tree->id] ?? 0;
                    $total = max(1, (int) $tree->nodes_count);
                    $isDone = in_array($tree->slug, $completedSlugs, true);
                @endphp
                <div class="bg-white border border-[#E5DDD0] rounded-2xl p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold {{ $isDone ? 'text-[#15803D]' : 'text-[#57534E]' }}">
                                {{ $isDone ? '✓ Tuntas' : "{$done}/{$total} Langkah" }}
                            </span>
                            @if($isDone)
                                <span class="px-2 py-0.5 rounded-full bg-[#DCFCE7] text-[#15803D] text-[10px] font-bold">Sertifikat Siap</span>
                            @endif
                        </div>
                        <h3 class="font-bold text-base text-[#1C1917] mt-1.5">{{ $tree->title }}</h3>
                        <div class="w-full h-2 bg-[#F4EFE6] rounded-full overflow-hidden mt-3">
                            <div class="h-full bg-[#15803D] rounded-full" style="width: {{ round(($done / $total) * 100) }}%"></div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-[#E5DDD0]">
                        @if($isDone)
                            <a href="{{ route('profile.certificate', $tree) }}"
                               class="w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs font-bold transition">
                                <i data-lucide="award" class="w-4 h-4"></i>
                                <span>Buka Sertifikat Digital</span>
                            </a>
                        @else
                            <a href="{{ route('skill-trees.show', $tree) }}"
                               class="w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#FAF6EE] hover:bg-[#F4EFE6] border border-[#E5DDD0] text-[#1C1917] text-xs font-semibold transition">
                                <span>Lanjutkan Topik</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Grid: Recent Daily Check-ins + Completed Steps Log -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Daily Check-in History -->
        <div class="lg:col-span-5 bg-white border border-[#E5DDD0] rounded-2xl p-5">
            <h2 class="font-bold text-base text-[#1C1917] mb-3">Riwayat Check-in Harian</h2>
            @if($recentCheckins->isEmpty())
                <p class="text-xs text-[#57534E] py-4 text-center">Belum ada catatan check-in harian.</p>
            @else
                <div class="space-y-2.5">
                    @foreach($recentCheckins as $item)
                        <div class="p-3 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0]">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-[#1C1917]">{{ $item->checked_in_date->locale('id')->translatedFormat('d M Y') }}</span>
                                <span class="font-bold text-[#15803D]">{{ $item->completedHabitsCount() }}/3 Kebiasaan</span>
                            </div>
                            <div class="flex flex-wrap gap-1.5 mt-2 text-[10px] font-semibold">
                                @if($item->sleep_ok)
                                    <span class="px-2 py-0.5 rounded-full bg-[#E0F2FE] text-[#0369A1]">Tidur &lt; 23:30</span>
                                @endif
                                @if($item->finance_ok)
                                    <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#B45309]">Uang Terkendali</span>
                                @endif
                                @if($item->green_ok)
                                    <span class="px-2 py-0.5 rounded-full bg-[#DCFCE7] text-[#15803D]">Aksi Hijau</span>
                                @endif
                            </div>
                            @if($item->note)
                                <p class="text-xs text-[#57534E] mt-1.5 italic">"{{ $item->note }}"</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Step Reflections Log -->
        <div class="lg:col-span-7 bg-white border border-[#E5DDD0] rounded-2xl p-5">
            <h2 class="font-bold text-base text-[#1C1917] mb-3">Jurnal Langkah Jalur Tumbuh</h2>
            @if($questLogs->isEmpty())
                <p class="text-xs text-[#57534E] py-4 text-center">Belum ada langkah Jalur Tumbuh yang dicatat.</p>
            @else
                <div class="space-y-3">
                    @foreach($questLogs as $log)
                        <div class="p-3.5 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#15803D]">{{ $log->node->skillTree->title }} &bull; Langkah {{ $log->node->node_number }}</span>
                                <span class="text-[11px] font-semibold text-[#57534E]">{{ $log->created_at->format('d M Y') }}</span>
                            </div>
                            <div class="font-bold text-sm text-[#1C1917] mt-1">{{ $log->node->title }}</div>
                            @if($log->proof_text)
                                <p class="text-xs text-[#57534E] mt-1">{{ $log->proof_text }}</p>
                            @endif
                            @if($log->peerReviews->isNotEmpty())
                                <div class="mt-2 pt-2 border-t border-[#E5DDD0] space-y-1">
                                    @foreach($log->peerReviews as $cheer)
                                        <div class="text-[11px] text-[#57534E]">
                                            <strong class="text-[#C2410C]">{{ $cheer->reviewer->name }}:</strong> "{{ $cheer->feedback }}"
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Top 10 Active Members -->
    <div class="bg-white border border-[#E5DDD0] rounded-2xl p-5">
        <h2 class="font-bold text-base text-[#1C1917] mb-3">Komunitas Paling Konsisten (Top 10)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            @foreach($leaderboard as $index => $member)
                <div class="flex items-center justify-between p-3 rounded-xl {{ $member->id === $user->id ? 'bg-[#DCFCE7]/50 border border-[#15803D]/30' : 'bg-[#FAF6EE] border border-[#E5DDD0]' }}">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-6 h-6 rounded-full bg-white border border-[#E5DDD0] text-xs font-bold text-[#1C1917] flex items-center justify-center shrink-0">
                            {{ $index + 1 }}
                        </span>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-[#1C1917] truncate">
                                {{ $member->name }} {{ $member->id === $user->id ? '(Kamu)' : '' }}
                            </div>
                            <div class="text-[10px] text-[#57534E] truncate">{{ $member->focusLabel() }}</div>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-[#15803D] shrink-0">{{ number_format((int) $member->xp) }} Poin</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
