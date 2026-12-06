@extends('layouts.app')

@section('title', 'Hari Ini — Habitree')

@section('content')
@php
    $todayCheckin = $checkinSummary['today_checkin'];
    $hasCheckedIn = $checkinSummary['has_checked_in_today'];
    $streakDays = $checkinSummary['streak_days'];
    $mascotImage = $checkinSummary['mascot_image'];
    $last7Days = $checkinSummary['last_7_days'];
    $todayCount = $todayCheckin ? $todayCheckin->completedHabitsCount() : 0;
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <!-- Greeting Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold text-[#15803D] uppercase tracking-wider">
                {{ \Carbon\Carbon::today()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
            <h1 class="font-bold text-2xl sm:text-3xl text-[#1C1917] mt-0.5">
                Halo, {{ $user->name }}
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-[#E5DDD0] text-xs font-bold text-[#C2410C]">
                <i data-lucide="flame" class="w-4 h-4"></i>
                <span>{{ $streakDays }} Hari Beruntun</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#DCFCE7] text-xs font-bold text-[#15803D]">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                <span>{{ number_format((int) $user->xp) }} Poin Tumbuh</span>
            </span>
        </div>
    </div>

    <!-- Bento Grid Row 1: Living Mascot (5 cols) + 5-Second Daily Check-in (7 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Living Mascot Card -->
        <div class="lg:col-span-5 bg-white border border-[#E5DDD0] rounded-2xl p-5 flex flex-col justify-between">
            <div class="bg-[#ECFDF5] border border-[#E5DDD0]/80 rounded-2xl p-5 flex flex-col items-center text-center">
                <img src="{{ asset($mascotImage) }}"
                     alt="{{ $hasCheckedIn ? 'Pohon Habitree Segar' : 'Pohon Habitree Menunggu Check-in' }}"
                     class="w-44 h-44 sm:w-48 sm:h-48 rounded-2xl object-cover shadow-xs">

                <div class="mt-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $hasCheckedIn ? 'bg-[#DCFCE7] text-[#15803D]' : 'bg-[#F4EFE6] text-[#57534E]' }}">
                    <span class="w-2 h-2 rounded-full {{ $hasCheckedIn ? 'bg-[#15803D]' : 'bg-[#C2410C]' }}"></span>
                    <span>{{ $hasCheckedIn ? "Sudah Check-in ({$todayCount}/3 kebiasaan)" : 'Menunggu Check-in Hari Ini' }}</span>
                </div>

                <h2 class="font-bold text-lg text-[#1C1917] mt-2.5">
                    @if($hasCheckedIn)
                        Pohonmu terlihat segar hari ini!
                    @else
                        Pohonmu sedang menunggumu...
                    @endif
                </h2>
                <p class="text-xs text-[#57534E] mt-1 leading-relaxed max-w-xs">
                    @if($hasCheckedIn)
                        Terima kasih sudah merawat kebiasaan baik hari ini. Kamu bisa memperbarui checklist kapan saja sebelum hari berganti.
                    @else
                        Centang minimal satu kebiasaan di samping dalam 5 detik agar pohonmu kembali ceria.
                    @endif
                </p>
            </div>

            <!-- 7-Day Consistency Strip -->
            <div class="mt-4 pt-4 border-t border-[#E5DDD0]">
                <div class="flex items-center justify-between text-xs font-semibold text-[#57534E] mb-2.5">
                    <span>Konsistensi 7 Hari Terakhir</span>
                    <span class="text-[#15803D]">{{ collect($last7Days)->where('completed_count', '>', 0)->count() }}/7 hari aktif</span>
                </div>
                <div class="grid grid-cols-7 gap-1.5">
                    @foreach($last7Days as $day)
                        @php
                            $count = $day['completed_count'];
                            $dotClass = match (true) {
                                $count >= 3 => 'bg-[#15803D] text-white border-[#15803D]',
                                $count >= 1 => 'bg-[#DCFCE7] text-[#15803D] border-[#15803D]/30',
                                default => 'bg-[#F4EFE6] text-[#57534E] border-[#E5DDD0]',
                            };
                        @endphp
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-full py-1.5 rounded-lg border text-[11px] font-bold text-center {{ $dotClass }} {{ $day['is_today'] ? 'ring-2 ring-[#15803D]/30' : '' }}"
                                 title="{{ $day['date'] }}: {{ $count }}/3 kebiasaan">
                                {{ $count > 0 ? $count : '·' }}
                            </div>
                            <span class="text-[10px] {{ $day['is_today'] ? 'font-bold text-[#15803D]' : 'text-[#57534E]' }}">
                                {{ $day['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 5-Second Daily Check-in Card -->
        <div class="lg:col-span-7 bg-white border border-[#E5DDD0] rounded-2xl p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-4 mb-5">
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#15803D]">
                            <i data-lucide="check-square" class="w-4 h-4"></i>
                            <span>CHECK-IN HARIAN 5 DETIK</span>
                        </span>
                        <h2 class="font-bold text-xl text-[#1C1917] mt-1">Bagaimana kebiasaanmu hari ini?</h2>
                        <p class="text-xs text-[#57534E] mt-1">Setiap kebiasaan bernilai <strong class="text-[#15803D]">+10 Poin Tumbuh</strong> (maksimal +30 poin/hari).</p>
                    </div>
                </div>

                <form method="POST"
                      action="{{ route('checkins.today.store') }}"
                      x-data="{
                        sleep: {{ old('sleep_ok', $todayCheckin?->sleep_ok) ? 'true' : 'false' }},
                        finance: {{ old('finance_ok', $todayCheckin?->finance_ok) ? 'true' : 'false' }},
                        green: {{ old('green_ok', $todayCheckin?->green_ok) ? 'true' : 'false' }},
                        submitting: false
                      }"
                      @submit="submitting = true"
                      class="space-y-3">
                    @csrf

                    <!-- Habit 1: Tidur -->
                    <label :class="sleep ? 'bg-[#DCFCE7]/50 border-[#15803D]' : 'bg-[#FAF6EE]/60 border-[#E5DDD0] hover:border-[#15803D]/40'"
                           class="flex items-center gap-4 p-4 rounded-xl border-2 cursor-pointer transition">
                        <input type="checkbox"
                               name="sleep_ok"
                               value="1"
                               x-model="sleep"
                               class="w-5 h-5 rounded border-[#E5DDD0] text-[#15803D] focus:ring-[#15803D] cursor-pointer">
                        <div class="w-10 h-10 rounded-xl bg-[#E0F2FE] text-[#0369A1] flex items-center justify-center shrink-0">
                            <i data-lucide="moon-star" class="w-5 h-5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-sm text-[#1C1917]">Tidur sebelum 23:30</div>
                            <div class="text-xs text-[#57534E]">Menjaga ritme istirahat &amp; energi esok hari</div>
                        </div>
                        <span class="text-xs font-bold text-[#15803D] shrink-0">+10 Poin</span>
                    </label>

                    <!-- Habit 2: Keuangan -->
                    <label :class="finance ? 'bg-[#DCFCE7]/50 border-[#15803D]' : 'bg-[#FAF6EE]/60 border-[#E5DDD0] hover:border-[#15803D]/40'"
                           class="flex items-center gap-4 p-4 rounded-xl border-2 cursor-pointer transition">
                        <input type="checkbox"
                               name="finance_ok"
                               value="1"
                               x-model="finance"
                               class="w-5 h-5 rounded border-[#E5DDD0] text-[#15803D] focus:ring-[#15803D] cursor-pointer">
                        <div class="w-10 h-10 rounded-xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center shrink-0">
                            <i data-lucide="wallet" class="w-5 h-5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-sm text-[#1C1917]">Pengeluaran hari ini terkendali</div>
                            <div class="text-xs text-[#57534E]">Sesuai batas harian &amp; bebas jajan impulsif</div>
                        </div>
                        <span class="text-xs font-bold text-[#15803D] shrink-0">+10 Poin</span>
                    </label>

                    <!-- Habit 3: Aksi Hijau -->
                    <label :class="green ? 'bg-[#DCFCE7]/50 border-[#15803D]' : 'bg-[#FAF6EE]/60 border-[#E5DDD0] hover:border-[#15803D]/40'"
                           class="flex items-center gap-4 p-4 rounded-xl border-2 cursor-pointer transition">
                        <input type="checkbox"
                               name="green_ok"
                               value="1"
                               x-model="green"
                               class="w-5 h-5 rounded border-[#E5DDD0] text-[#15803D] focus:ring-[#15803D] cursor-pointer">
                        <div class="w-10 h-10 rounded-xl bg-[#DCFCE7] text-[#15803D] flex items-center justify-center shrink-0">
                            <i data-lucide="leaf" class="w-5 h-5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-sm text-[#1C1917]">Minimal 1 aksi hijau hari ini</div>
                            <div class="text-xs text-[#57534E]">Bawa tumbler, kurangi plastik, atau habiskan makanan</div>
                        </div>
                        <span class="text-xs font-bold text-[#15803D] shrink-0">+10 Poin</span>
                    </label>

                    <!-- Optional Note -->
                    <div class="pt-1">
                        <label for="checkin-note" class="block text-xs font-semibold text-[#57534E] mb-1">Catatan singkat hari ini (opsional)</label>
                        <input id="checkin-note"
                               type="text"
                               name="note"
                               value="{{ old('note', $todayCheckin?->note) }}"
                               maxlength="300"
                               placeholder="Contoh: Bawa botol minum ke kampus & masak makan malam sendiri"
                               class="w-full rounded-xl bg-[#FAF6EE]/60 border border-[#E5DDD0] focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/20 text-sm text-[#1C1917] px-3.5 py-2.5 outline-none transition">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                :disabled="submitting || (!sleep && !finance && !green)"
                                :class="(!sleep && !finance && !green)
                                    ? 'bg-[#F4EFE6] text-[#57534E] cursor-not-allowed'
                                    : 'bg-[#15803D] hover:bg-[#166534] text-white cursor-pointer'"
                                class="w-full py-3.5 rounded-xl font-bold text-sm shadow-xs transition flex items-center justify-center gap-2 disabled:opacity-60">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span x-text="submitting ? 'Menyimpan...' : '{{ $hasCheckedIn ? 'Perbarui Check-in Hari Ini' : 'Simpan Check-in Hari Ini' }}'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bento Grid Row 2: Active Growth Path (7 cols) + Lingkar Apresiasi Preview (5 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Active Growth Path -->
        <div class="lg:col-span-7 bg-white border border-[#E5DDD0] rounded-2xl p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <span class="text-xs font-bold text-[#15803D] uppercase tracking-wider">Jalur Tumbuh Fokusmu</span>
                        <h2 class="font-bold text-xl text-[#1C1917] mt-1">{{ $activeTree->title }}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#DCFCE7] text-[#15803D] text-xs font-bold shrink-0">
                        {{ $activeCompletedCount }}/7 Langkah
                    </span>
                </div>

                <div class="w-full h-2.5 bg-[#F4EFE6] rounded-full overflow-hidden mt-4">
                    <div class="h-full bg-[#15803D] rounded-full transition-all duration-300"
                         style="width: {{ round(($activeCompletedCount / 7) * 100) }}%"></div>
                </div>

                @if($nextNode)
                    <div class="mt-5 p-4 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0]">
                        <div class="text-xs font-semibold text-[#57534E]">
                            Langkah Berikutnya &bull; Langkah {{ $nextNode->node_number }} dari 7
                        </div>
                        <div class="font-bold text-base text-[#1C1917] mt-1">{{ $nextNode->title }}</div>
                        <p class="text-xs text-[#57534E] mt-1 line-clamp-2">{{ $nextNode->description }}</p>
                    </div>
                @else
                    <div class="mt-5 p-4 rounded-xl bg-[#DCFCE7]/60 border border-[#15803D]/25">
                        <div class="font-bold text-sm text-[#15803D]">Semua 7 langkah pada topik ini sudah tuntas!</div>
                        <p class="text-xs text-[#14532D] mt-1">Kamu bisa mengunduh sertifikat digital atau mencoba 2 topik lainnya.</p>
                    </div>
                @endif
            </div>

            <div class="mt-5 pt-4 border-t border-[#E5DDD0] flex flex-wrap items-center justify-between gap-3">
                <div class="text-xs text-[#57534E]">
                    Total langkah tuntas di semua topik: <strong class="text-[#1C1917]">{{ $totalCompletedSteps }}/21</strong>
                </div>
                <a href="{{ route('skill-trees.show', $activeTree) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs font-bold transition">
                    <span>Buka Jalur Tumbuh</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

        <!-- Lingkar Apresiasi Preview -->
        <div class="lg:col-span-5 bg-white border border-[#E5DDD0] rounded-2xl p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <span class="text-xs font-bold text-[#C2410C] uppercase tracking-wider">Komunitas</span>
                        <h2 class="font-bold text-lg text-[#1C1917] mt-0.5">Lingkar Apresiasi</h2>
                    </div>
                    <a href="{{ route('reviews.index') }}" class="text-xs font-semibold text-[#15803D] hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                @if($recentCircleEntries->isEmpty())
                    <div class="p-4 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] text-center text-xs text-[#57534E]">
                        Belum ada refleksi terbaru yang dibagikan. Bagikan progresmu dari Jalur Tumbuh!
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($recentCircleEntries as $entry)
                            <div class="p-3.5 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0]">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-[#1C1917] truncate">{{ $entry->user->name }}</span>
                                    <span class="text-[11px] font-semibold text-[#15803D] shrink-0">{{ $entry->node->skillTree->title }}</span>
                                </div>
                                <div class="text-xs font-semibold text-[#57534E] mt-1">{{ $entry->node->title }}</div>
                                @if($entry->proof_text)
                                    <p class="text-xs text-[#57534E] mt-1 line-clamp-2">"{{ $entry->proof_text }}"</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mt-4 pt-4 border-t border-[#E5DDD0]">
                <a href="{{ route('reviews.index') }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#F4EFE6] hover:bg-[#E5DDD0]/70 text-[#1C1917] text-xs font-bold transition">
                    <i data-lucide="heart-handshake" class="w-4 h-4 text-[#C2410C]"></i>
                    <span>Beri Semangat (+5 Poin Apresiasi)</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
