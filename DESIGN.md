# DESIGN.md - Sistem Desain & Panduan UI/UX

Tema visual aplikasi ini adalah **Modern Dark RPG**: bersih, kontras tinggi, nyaman dibaca, dengan efek cahaya (*glow*) halus hanya pada elemen interaktif yang aktif.

## 1. Palet Warna (Hex & Tailwind Class)
- **Background Utama:** `#020617` (`bg-slate-950`)
- **Permukaan Kartu (Surface/Card):** `#0F172A` (`bg-slate-900`)
- **Border Halus:** `#1E293B` (`border-slate-800`)
- **Teks Utama:** `#F8FAFC` (`text-slate-50`)
- **Teks Sekunder / Deskripsi:** `#94A3B8` (`text-slate-400`)

### Warna Aksen per Class / Skill Tree
- **The Strategist (Keuangan):** `#FBBF24` (`amber-400` / `amber-500`)
- **The Vitality (Kesehatan):** `#22D3EE` (`cyan-400` / `cyan-500`)
- **The Guardian (Lingkungan):** `#34D399` (`emerald-400` / `emerald-500`)

### Warna Status
- **Success / Approved:** `#10B981` (`emerald-500`)
- **Warning / Pending:** `#F59E0B` (`amber-500`)
- **Error / Rejected:** `#EF4444` (`red-500`)
- **Locked / Disabled:** `#475569` (`slate-600`, `opacity-40`)

## 2. Tipografi (Google Fonts)
- **Heading, Judul Node & Angka Level/XP:** `Space Grotesk` (Weight: 600, 700)
- **Body Text, Deskripsi & Form:** `Plus Jakarta Sans` (Weight: 400, 500, 600)

## 3. Aturan Spacing & Radius
- **Container Utama:** `max-w-6xl mx-auto px-4 sm:px-6 lg:px-8`
- **Padding Kartu:** `p-5` atau `p-6`
- **Jarak Antar Elemen (Gap):** `gap-4` (komponen kecil), `gap-6` (antar kartu/grid)
- **Border Radius:** `rounded-xl` (tombol/input), `rounded-2xl` (kartu & modal), `rounded-full` (avatar/badge/XP bar)

## 4. Contoh Komponen UI (Tailwind + DaisyUI)

### A. Status Node di Peta Skill Tree
- **Terkunci (`LOCKED`):**
  `bg-slate-900/50 border border-slate-800 text-slate-500 opacity-50 cursor-not-allowed` (dengan ikon `lock` dari Lucide).
- **Tersedia (`UNLOCKED`):**
  `bg-slate-900 border-2 border-cyan-400 text-white shadow-lg shadow-cyan-500/30 hover:scale-105 transition cursor-pointer` (dengan indikator `animate-pulse`).
- **Menunggu Review (`PENDING`):**
  `bg-slate-900 border-2 border-amber-400 text-amber-200` (dengan badge kecil `Pending`).
- **Selesai (`APPROVED`):**
  `bg-emerald-950/60 border-2 border-emerald-400 text-emerald-100 shadow-md shadow-emerald-500/20` (dengan ikon `check-circle`).

### B. XP Progress Bar (Header)
```html
<div class="flex items-center gap-3 bg-slate-900 border border-slate-800 px-4 py-2 rounded-full">
    <span class="font-bold text-amber-400 text-sm">Lv. {{ auth()->user()->level }}</span>
    <progress class="progress progress-info w-24 h-2" value="70" max="100"></progress>
    <span class="text-xs text-slate-400">{{ auth()->user()->xp }} XP</span>
</div>
```

## 5. Micro-Interactions
- Klik node membuka **Modal / Drawer** menggunakan Alpine.js (tanpa reload halaman).
- Jalankan **Canvas Confetti** saat pengguna naik level atau menyelesaikan Node Boss (Node 7).