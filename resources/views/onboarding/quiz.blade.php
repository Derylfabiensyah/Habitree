@extends('layouts.app')

@section('title', 'Pilih Fokus Kebiasaan — Habitree')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-4"
     x-data="{
        mode: 'quiz',
        step: 0,
        total: {{ count($questions) }},
        answers: {
            q1: '{{ old('answers.q1', '') }}',
            q2: '{{ old('answers.q2', '') }}',
            q3: '{{ old('answers.q3', '') }}',
            q4: '{{ old('answers.q4', '') }}',
            q5: '{{ old('answers.q5', '') }}'
        },
        manualClass: '{{ old('primary_class', '') }}',
        selectAnswer(qId, key) {
            this.answers[qId] = key;
        },
        canAdvance(qId) {
            return this.answers[qId] !== '';
        },
        allAnswered() {
            return ['q1','q2','q3','q4','q5'].every(k => this.answers[k] !== '');
        }
     }">

    <!-- Header -->
    <div class="text-center mb-8">
        <div class="w-24 h-24 mx-auto mb-4 rounded-2xl bg-[#ECFDF5] border border-[#E5DDD0] overflow-hidden shadow-xs">
            <img src="{{ asset('images/mascot/habitree-happy.jpg') }}" alt="Maskot Habitree" class="w-full h-full object-cover">
        </div>
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#DCFCE7] text-xs font-semibold text-[#15803D] mb-3">
            <i data-lucide="sprout" class="w-3.5 h-3.5"></i>
            <span>Mulai Perjalananmu</span>
        </div>
        <h1 class="font-bold text-2xl sm:text-3xl text-[#1C1917]">Tentukan Fokus Kebiasaan Awalmu</h1>
        <p class="text-sm text-[#57534E] mt-2 max-w-xl mx-auto">
            Jawab 5 pertanyaan singkat untuk menemukan jalur tumbuh paling relevan, atau pilih sendiri topik yang ingin kamu prioritaskan.
        </p>

        <!-- Toggle Mode -->
        <div class="mt-5 flex justify-center">
            <button type="button"
                    @click="mode = (mode === 'quiz' ? 'manual' : 'quiz')"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-[#F4EFE6] border border-[#E5DDD0] text-xs font-semibold text-[#57534E] transition cursor-pointer">
                <span x-show="mode === 'quiz'">Lewati &amp; Pilih Topik Sendiri</span>
                <span x-show="mode === 'manual'" style="display: none;">Kembali ke Kuis 5 Pertanyaan</span>
            </button>
        </div>
    </div>

    <!-- Mode 1: Kuis 5 Pertanyaan -->
    <form method="POST" action="{{ route('onboarding.store') }}" x-show="mode === 'quiz'" class="bg-white border border-[#E5DDD0] rounded-2xl p-6 sm:p-8 shadow-xs">
        @csrf
        <input type="hidden" name="mode" value="quiz">
        <input type="hidden" name="answers[q1]" :value="answers.q1">
        <input type="hidden" name="answers[q2]" :value="answers.q2">
        <input type="hidden" name="answers[q3]" :value="answers.q3">
        <input type="hidden" name="answers[q4]" :value="answers.q4">
        <input type="hidden" name="answers[q5]" :value="answers.q5">

        <!-- Progress Header -->
        <div class="flex items-center justify-between text-xs font-semibold text-[#57534E] mb-3">
            <span class="text-[#15803D]" x-text="`Pertanyaan ${step + 1} dari ${total}`"></span>
            <span x-text="`${Math.round(((step + 1) / total) * 100)}%`"></span>
        </div>
        <div class="w-full h-2 bg-[#F4EFE6] rounded-full overflow-hidden mb-8">
            <div class="h-full bg-[#15803D] rounded-full transition-all duration-300"
                 :style="`width: ${((step + 1) / total) * 100}%`"></div>
        </div>

        <!-- Pertanyaan per Layar -->
        @foreach($questions as $index => $q)
            <div x-show="step === {{ $index }}" x-transition.opacity.duration.200ms>
                <h2 class="font-bold text-xl sm:text-2xl text-[#1C1917] leading-snug mb-6">
                    {{ $q['question'] }}
                </h2>

                <div class="space-y-3">
                    @foreach($q['options'] as $option)
                        <button type="button"
                                @click="selectAnswer('{{ $q['id'] }}', '{{ $option['key'] }}')"
                                :class="answers['{{ $q['id'] }}'] === '{{ $option['key'] }}'
                                    ? 'bg-[#DCFCE7]/60 border-[#15803D] text-[#1C1917]'
                                    : 'bg-[#FAF6EE]/60 border-[#E5DDD0] text-[#57534E] hover:border-[#15803D]/40'"
                                class="w-full text-left p-4 rounded-xl border-2 transition flex items-start gap-3.5 cursor-pointer">
                            <span :class="answers['{{ $q['id'] }}'] === '{{ $option['key'] }}'
                                    ? 'bg-[#15803D] text-white border-[#15803D]'
                                    : 'bg-white text-[#57534E] border-[#E5DDD0]'"
                                  class="w-7 h-7 rounded-lg border font-bold text-xs flex items-center justify-center uppercase shrink-0 mt-0.5">
                                {{ $option['key'] }}
                            </span>
                            <span class="text-sm sm:text-base font-medium leading-relaxed">{{ $option['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <!-- Navigation Buttons -->
                <div class="mt-8 flex items-center justify-between gap-4 pt-6 border-t border-[#E5DDD0]">
                    <button type="button"
                            @click="step = Math.max(0, step - 1)"
                            x-show="step > 0"
                            class="px-4 py-2.5 rounded-xl bg-[#FAF6EE] border border-[#E5DDD0] hover:bg-[#F4EFE6] text-sm font-semibold text-[#57534E] transition cursor-pointer">
                        &larr; Sebelumnya
                    </button>
                    <div x-show="step === 0"></div>

                    @if($index < count($questions) - 1)
                        <button type="button"
                                @click="if (canAdvance('{{ $q['id'] }}')) step++"
                                :disabled="!canAdvance('{{ $q['id'] }}')"
                                :class="canAdvance('{{ $q['id'] }}')
                                    ? 'bg-[#15803D] hover:bg-[#166534] text-white cursor-pointer'
                                    : 'bg-[#F4EFE6] text-[#57534E]/60 cursor-not-allowed'"
                                class="px-6 py-2.5 rounded-xl font-bold text-sm transition">
                            Lanjut &rarr;
                        </button>
                    @else
                        <button type="submit"
                                :disabled="!allAnswered()"
                                :class="allAnswered()
                                    ? 'bg-[#15803D] hover:bg-[#166534] text-white cursor-pointer'
                                    : 'bg-[#F4EFE6] text-[#57534E]/60 cursor-not-allowed'"
                                class="px-6 py-2.5 rounded-xl font-bold text-sm transition">
                            Simpan Fokus &amp; Mulai
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </form>

    <!-- Mode 2: Pilih Manual Topik -->
    <form method="POST" action="{{ route('onboarding.store') }}" x-show="mode === 'manual'" style="display: none;" class="space-y-6">
        @csrf
        <input type="hidden" name="mode" value="manual">
        <input type="hidden" name="primary_class" :value="manualClass">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($classes as $classItem)
                @php
                    $friendlyRole = match($classItem['name']) {
                        'The Strategist' => 'Pengelola Keuangan',
                        'The Vitality' => 'Penjaga Pola Tidur & Energi',
                        'The Guardian' => 'Penggerak Aksi Hijau',
                        default => 'Fokus Kebiasaan',
                    };
                @endphp
                <button type="button"
                        @click="manualClass = '{{ $classItem['name'] }}'"
                        :class="manualClass === '{{ $classItem['name'] }}'
                            ? 'bg-[#DCFCE7]/50 border-2 border-[#15803D]'
                            : 'bg-white border border-[#E5DDD0] hover:border-[#15803D]/50'"
                        class="text-left p-6 rounded-2xl transition cursor-pointer flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-[#15803D]">{{ $friendlyRole }}</span>
                        <h3 class="font-bold text-lg text-[#1C1917] mt-1">{{ $classItem['topic'] }}</h3>
                        <p class="text-sm text-[#57534E] mt-2 leading-relaxed">{{ $classItem['description'] }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E5DDD0] text-xs font-semibold"
                         :class="manualClass === '{{ $classItem['name'] }}' ? 'text-[#15803D]' : 'text-[#57534E]'">
                        <span x-text="manualClass === '{{ $classItem['name'] }}' ? '✓ Terpilih' : 'Klik untuk memilih'"></span>
                    </div>
                </button>
            @endforeach
        </div>

        <div class="flex justify-center">
            <button type="submit"
                    :disabled="manualClass === ''"
                    :class="manualClass !== ''
                        ? 'bg-[#15803D] hover:bg-[#166534] text-white cursor-pointer'
                        : 'bg-[#F4EFE6] text-[#57534E]/60 cursor-not-allowed'"
                    class="px-8 py-3 rounded-xl font-bold text-sm transition">
                Mulai dengan Topik Terpilih
            </button>
        </div>
    </form>
</div>
@endsection
