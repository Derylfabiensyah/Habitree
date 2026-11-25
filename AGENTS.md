# AGENTS.md - Aturan Teknis & Panduan Pengembangan

Dokumen ini menjadi panduan utama bagi developer dan AI coding assistant dalam membangun aplikasi **LifeQuest (Life-Skill RPG)**.

## 1. Tech Stack
- **Bahasa Pemrograman:** PHP 8.2+, JavaScript (ES6+)
- **Backend Framework:** Laravel 11 (MVC + Service Pattern)
- **Autentikasi:** Laravel Breeze (Blade Stack, Session-based Auth, CSRF Protection)
- **Database:** Supabase (PostgreSQL) diakses melalui Laravel Eloquent ORM & Migrations
- **Frontend Styling:** Tailwind CSS + DaisyUI (Dark Mode RPG)
- **Frontend Interactivity:** Alpine.js (bawaan Breeze), Lucide Icons (CDN), Canvas Confetti (CDN)
- **Build Tool:** Vite + NPM

## 2. Struktur Folder Penting
```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── OnboardingController.php   # Logika kuis 5 pertanyaan & penentuan Class
│   │   ├── SkillTreeController.php    # Menampilkan peta 7 node & status prerequisite
│   │   ├── SubmissionController.php   # Upload bukti quest & validasi anti-bypass
│   │   ├── PeerReviewController.php   # Antrean review & proses approve/reject
│   │   └── ProfileController.php      # Profil RPG, Badge, Quest Log, Leaderboard
│   └── Requests/                      # Form Request untuk validasi input ketat
├── Models/
│   ├── User.php
│   ├── SkillTree.php
│   ├── Node.php
│   ├── Submission.php
│   └── PeerReview.php
└── Services/
    ├── SkillTreeService.php           # Algoritma Graph/DAG prerequisite checking
    └── GamificationService.php        # Perhitungan konsensus review, XP, & Leveling
database/
├── migrations/                        # Skema 6 tabel utama (PostgreSQL compatible)
└── seeders/
    └── LifeSkillSeeder.php            # Data 3 Skill Tree (21 node) + 2 Akun Demo
resources/
└── views/
    ├── layouts/app.blade.php          # Layout utama + Status Bar RPG (XP/Level)
    ├── onboarding/quiz.blade.php      # Halaman kuis Character Creation
    ├── skill-trees/show.blade.php     # Peta 7 node + Modal detail Quest
    ├── reviews/index.blade.php        # Halaman Guild Hall / Bantu Review
    └── profile/rpg.blade.php          # Character Sheet, Badge, & Leaderboard
```

## 3. Aturan Gaya Kode (Code Style)
- **Standar PHP:** Ikuti **PSR-12** (indentasi 4 spasi, penamaan *camelCase* untuk method/variabel, *PascalCase* untuk Class).
- **Thin Controller, Fat Service:** Jangan menaruh logika bisnis berat (seperti cek *prerequisite* atau hitung konsensus *peer-review*) di dalam Controller. Pisahkan ke folder `app/Services/`.
- **Komentar Kode:** Wajib berikan komentar singkat (`//` atau DocBlock) pada fungsi logika inti (algoritma *prerequisite*, konsensus review, dan rumus *leveling*) untuk mempermudah penilaian *Kerapihan Code*.
- **Keamanan Wajib:**
  - Selalu gunakan **Eloquent / Query Builder** (dilarang raw SQL tanpa *parameter binding*).
  - Validasi *server-side* di setiap endpoint (`FormRequest` atau `$request->validate()`).
  - Cek kepemilikan & *prerequisite* di *backend* sebelum menyimpan *submission* (anti-bypass).
  - Cek `reviewer_id !== submission.user_id` di *backend* (anti *self-review*).
  - Hindari *N+1 Query*: selalu gunakan *Eager Loading* (`with(...)`).

## 4. Perintah Terminal Utama
- Instalasi dependency PHP: `composer install`
- Instalasi dependency JS: `npm install`
- Jalankan migrasi & data awal: `php artisan migrate:fresh --seed`
- Link storage foto bukti: `php artisan storage:link`
- Jalankan server lokal: `php artisan serve`
- Jalankan compiler Tailwind/Vite: `npm run dev`
- Cek kerapihan kode (Laravel Pint): `./vendor/bin/pint`