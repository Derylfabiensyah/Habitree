@extends('layouts.app')

@section('title', 'Sertifikat Mastery: ' . $skillTree->title . ' — Habitree')

@section('content')
@php
    $accentBorder = match($skillTree->accent_color) {
        'amber' => 'border-amber-400/60 shadow-amber-500/15',
        'cyan' => 'border-cyan-400/60 shadow-cyan-500/15',
        'emerald' => 'border-emerald-400/60 shadow-emerald-500/15',
        default => 'border-cyan-400/60 shadow-cyan-500/15',
    };

    $accentText = match($skillTree->accent_color) {
        'amber' => 'text-amber-400',
        'cyan' => 'text-cyan-400',
        'emerald' => 'text-emerald-400',
        default => 'text-cyan-400',
    };

    $accentPill = match($skillTree->accent_color) {
        'amber' => 'bg-amber-400/15 border-amber-400/40 text-amber-300',
        'cyan' => 'bg-cyan-400/15 border-cyan-400/40 text-cyan-300',
        'emerald' => 'bg-emerald-400/15 border-emerald-400/40 text-emerald-300',
        default => 'bg-cyan-400/15 border-cyan-400/40 text-cyan-300',
    };
@endphp

<style>
    @media print {
        @page {
            size: landscape;
            margin: 10mm;
        }
        body {
            background-color: #020617 !important;
            color: #f8fafc !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .certificate-wrapper {
            padding: 0 !important;
            max-width: 100% !important;
        }
        .certificate-card {
            box-shadow: none !important;
            break-inside: avoid;
        }
    }
</style>

<div class="certificate-wrapper max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <!-- Action Bar (Hidden when printing) -->
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('profile.rpg') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-800 text-sm font-medium text-slate-300 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Profil</span>
        </a>

        <button type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-400 to-emerald-400 hover:opacity-95 text-slate-950 font-display font-bold text-sm shadow-lg shadow-cyan-500/20 transition cursor-pointer">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    <!-- Digital Certificate Card -->
    <div class="certificate-card relative overflow-hidden bg-slate-900 border-2 {{ $accentBorder }} rounded-2xl p-6 sm:p-10 shadow-2xl">
        <!-- Subtle Corner Glow -->
        <div class="absolute -top-24 -right-24 w-64 h-64 rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>

        <!-- Inner Ornamental Frame -->
        <div class="relative border border-slate-800 rounded-2xl p-6 sm:p-8 bg-slate-950/60 space-y-8">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-6">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-400 to-cyan-500 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                        <i data-lucide="sprout" class="w-6 h-6 text-slate-950"></i>
                    </div>
                    <div>
                        <div class="font-display font-bold text-xl text-slate-50 leading-none">Habitree</div>
                        <div class="text-[11px] uppercase tracking-widest text-cyan-400 font-semibold mt-1">Certificate of Life-Skill Mastery</div>
                    </div>
                </div>

                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border text-xs font-bold uppercase tracking-wider {{ $accentPill }} self-start sm:self-auto">
                    <i data-lucide="award" class="w-4 h-4"></i>
                    <span>Master {{ $skillTree->class_name }}</span>
                </div>
            </div>

            <!-- Recipient Section -->
            <div class="text-center space-y-3 py-2">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-400 font-semibold">Diberikan Secara Resmi Kepada</p>
                <h1 class="font-display font-bold text-3xl sm:text-4xl text-slate-50 tracking-tight">
                    {{ $user->name }}
                </h1>
                <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Telah menaklukkan seluruh <strong class="text-slate-50">7 Tantangan Praktik Nyata</strong> termasuk <strong class="{{ $accentText }}">Capstone Quest</strong> serta lolos validasi komunitas (<em>Peer-Review</em>) pada jalur:
                </p>
                <div class="pt-1">
                    <span class="font-display font-bold text-2xl sm:text-3xl {{ $accentText }}">
                        {{ $skillTree->title }}
                    </span>
                </div>
            </div>

            <!-- 7 Mastered Skills Grid -->
            <div class="space-y-3">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400 text-center">
                    Daftar 7 Keterampilan yang Dikuasai
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($skillTree->nodes as $node)
                        <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-800 {{ $node->node_number === 7 ? 'sm:col-span-2 border-emerald-500/40 bg-emerald-950/20' : '' }}">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-6 h-6 rounded-lg bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 font-display font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $node->node_number }}
                                </span>
                                <span class="text-sm font-medium text-slate-100 truncate">
                                    {{ $node->title }}
                                    @if($node->node_number === 7)
                                        <span class="ml-1.5 text-[10px] font-bold uppercase tracking-wider text-amber-400">(Capstone)</span>
                                    @endif
                                </span>
                            </div>
                            <span class="text-xs font-display font-semibold text-emerald-400 shrink-0">✓ Lulus</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Footer Metadata -->
            <div class="pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 text-xs text-slate-400">
                <div class="space-y-1">
                    <div>Gelar Class: <strong class="text-slate-200">{{ $skillTree->class_name }}</strong></div>
                    <div>Tanggal Selesai: <strong class="text-slate-200">{{ \Illuminate\Support\Carbon::parse($completedAt)->translatedFormat('d F Y') }}</strong></div>
                </div>
                <div class="sm:text-right space-y-1">
                    <div class="font-display font-bold text-slate-200">Habitree Guild Verification</div>
                    <div class="font-mono text-[11px] text-slate-500">ID Sertifikat: {{ $certificateCode }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
