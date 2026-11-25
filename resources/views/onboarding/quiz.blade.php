@extends('layouts.app')

@section('title', 'Character Creation — Habitree')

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
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900 border border-slate-800 text-xs font-semibold text-cyan-400 mb-3">
            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
            <span>Character Creation</span>
        </div>
        <h1 class="font-display font-bold text-3xl sm:text-4xl text-slate-50">Tentukan Class Awalmu</h1>
        <p class="text-sm text-slate-400 mt-2 max-w-xl mx-auto">
            Jawab 5 pertanyaan singkat untuk menemukan fokus Skill Tree paling cocok, atau pilih manual sesuai tujuanmu.
        </p>

        <!-- Toggle Mode -->
        <div class="mt-5 flex justify-center">
            <button type="button"
                    @click="mode = (mode === 'quiz' ? 'manual' : 'quiz')"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-slate-300 transition cursor-pointer">
                <span x-show="mode === 'quiz'">Lewati / Pilih Manual Class</span>
                <span x-show="mode === 'manual'" style="display: none;">Kembali ke Kuis 5 Pertanyaan</span>
            </button>
        </div>
    </div>

    <!-- Mode 1: Kuis 5 Pertanyaan (1 pertanyaan per layar) -->
    <form method="POST" action="{{ route('onboarding.store') }}" x-show="mode === 'quiz'" class="bg-slate-900/80 backdrop-blur-xl border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/40">
        @csrf
        <input type="hidden" name="mode" value="quiz">
        <input type="hidden" name="answers[q1]" :value="answers.q1">
        <input type="hidden" name="answers[q2]" :value="answers.q2">
        <input type="hidden" name="answers[q3]" :value="answers.q3">
        <input type="hidden" name="answers[q4]" :value="answers.q4">
        <input type="hidden" name="answers[q5]" :value="answers.q5">

        <!-- Progress Header -->
        <div class="flex items-center justify-between text-xs font-semibold text-slate-400 mb-3">
            <span class="font-display text-cyan-400" x-text="`Pertanyaan ${step + 1} dari ${total}`"></span>
            <span x-text="`${Math.round(((step + 1) / total) * 100)}%`"></span>
        </div>
        <div class="w-full h-2 bg-slate-950 rounded-full overflow-hidden mb-8 border border-slate-800">
            <div class="h-full bg-gradient-to-r from-cyan-400 to-emerald-400 transition-all duration-300"
                 :style="`width: ${((step + 1) / total) * 100}%`"></div>
        </div>

        <!-- Pertanyaan per Layar -->
        @foreach($questions as $index => $q)
            <div x-show="step === {{ $index }}" x-transition.opacity.duration.200ms>
                <h2 class="font-display font-bold text-xl sm:text-2xl text-slate-50 leading-snug mb-6">
                    {{ $q['question'] }}
                </h2>

                <div class="space-y-3">
                    @foreach($q['options'] as $option)
                        <button type="button"
                                @click="selectAnswer('{{ $q['id'] }}', '{{ $option['key'] }}')"
                                :class="answers['{{ $q['id'] }}'] === '{{ $option['key'] }}'
                                    ? 'bg-cyan-500/10 border-cyan-400 text-slate-50 shadow-lg shadow-cyan-500/10'
                                    : 'bg-slate-950 border-slate-800 text-slate-300 hover:border-slate-700 hover:bg-slate-950/80'"
                                class="w-full text-left p-4 rounded-xl border-2 transition flex items-start gap-3.5 cursor-pointer">
                            <span :class="answers['{{ $q['id'] }}'] === '{{ $option['key'] }}'
                                    ? 'bg-cyan-400 text-slate-950 border-cyan-400'
                                    : 'bg-slate-900 text-slate-400 border-slate-700'"
                                  class="w-7 h-7 rounded-lg border font-display font-bold text-xs flex items-center justify-center uppercase shrink-0 mt-0.5">
                                {{ $option['key'] }}
                            </span>
                            <span class="text-sm sm:text-base font-medium leading-relaxed">{{ $option['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <!-- Navigation Buttons -->
                <div class="mt-8 flex items-center justify-between gap-4 pt-6 border-t border-slate-800">
                    <button type="button"
                            @click="step = Math.max(0, step - 1)"
                            x-show="step > 0"
                            class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 hover:border-slate-700 text-sm font-medium text-slate-300 transition cursor-pointer">
                        &larr; Sebelumnya
                    </button>
                    <div x-show="step === 0"></div>

                    @if($index < count($questions) - 1)
                        <button type="button"
                                @click="if (canAdvance('{{ $q['id'] }}')) step++"
                                :disabled="!canAdvance('{{ $q['id'] }}')"
                                :class="canAdvance('{{ $q['id'] }}')
                                    ? 'bg-cyan-400 hover:bg-cyan-300 text-slate-950 cursor-pointer'
                                    : 'bg-slate-800 text-slate-500 cursor-not-allowed'"
                                class="px-6 py-2.5 rounded-xl font-display font-bold text-sm transition">
                            Lanjut &rarr;
                        </button>
                    @else
                        <button type="submit"
                                :disabled="!allAnswered()"
                                :class="allAnswered()
                                    ? 'bg-gradient-to-r from-cyan-400 to-emerald-400 text-slate-950 shadow-lg shadow-cyan-500/20 cursor-pointer'
                                    : 'bg-slate-800 text-slate-500 cursor-not-allowed'"
                                class="px-6 py-2.5 rounded-xl font-display font-bold text-sm transition">
                            Lihat Class &amp; Masuk Skill Tree
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </form>

    <!-- Mode 2: Pilih Manual Class -->
    <form method="POST" action="{{ route('onboarding.store') }}" x-show="mode === 'manual'" style="display: none;" class="space-y-6">
        @csrf
        <input type="hidden" name="mode" value="manual">
        <input type="hidden" name="primary_class" :value="manualClass">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($classes as $classItem)
                @php
                    $ringClass = match($classItem['accent']) {
                        'amber' => 'border-amber-400 shadow-lg shadow-amber-500/15',
                        'cyan' => 'border-cyan-400 shadow-lg shadow-cyan-500/15',
                        'emerald' => 'border-emerald-400 shadow-lg shadow-emerald-500/15',
                        default => 'border-cyan-400',
                    };
                    $textAccent = match($classItem['accent']) {
                        'amber' => 'text-amber-400',
                        'cyan' => 'text-cyan-400',
                        'emerald' => 'text-emerald-400',
                        default => 'text-cyan-400',
                    };
                @endphp
                <button type="button"
                        @click="manualClass = '{{ $classItem['name'] }}'"
                        :class="manualClass === '{{ $classItem['name'] }}'
                            ? 'bg-slate-900/95 backdrop-blur-xl border-2 {{ $ringClass }}'
                            : 'bg-slate-900/70 backdrop-blur-md border border-slate-800 hover:border-slate-700 hover:-translate-y-0.5'"
                        class="text-left p-6 rounded-2xl transition cursor-pointer flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider {{ $textAccent }}">{{ $classItem['name'] }}</span>
                        <h3 class="font-display font-bold text-xl text-slate-50 mt-1">{{ $classItem['topic'] }}</h3>
                        <p class="text-sm text-slate-400 mt-2 leading-relaxed">{{ $classItem['description'] }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-800 text-xs font-semibold"
                         :class="manualClass === '{{ $classItem['name'] }}' ? '{{ $textAccent }}' : 'text-slate-500'">
                        <span x-text="manualClass === '{{ $classItem['name'] }}' ? '✓ Terpilih' : 'Klik untuk memilih'"></span>
                    </div>
                </button>
            @endforeach
        </div>

        <div class="flex justify-center">
            <button type="submit"
                    :disabled="manualClass === ''"
                    :class="manualClass !== ''
                        ? 'bg-gradient-to-r from-cyan-400 to-emerald-400 text-slate-950 shadow-lg shadow-cyan-500/20 cursor-pointer'
                        : 'bg-slate-800 text-slate-500 cursor-not-allowed'"
                    class="px-8 py-3 rounded-xl font-display font-bold text-sm transition">
                Mulai dengan Class Terpilih
            </button>
        </div>
    </form>
</div>
@endsection
