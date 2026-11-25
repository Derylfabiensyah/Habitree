# LifeQuest — Life-Skill RPG Web App

**LifeQuest** adalah aplikasi web *gamified self-improvement* berbasis **Skill Tree RPG** dan **Peer-Review Komunitas** untuk melatih *life skills* sehari-hari (Keuangan, Kesehatan, Gaya Hidup, Lingkungan, dan Sosial).

## Fitur Utama
- **Character Creation Quiz:** Kuis minat bakat singkat untuk menentukan *Starter Class* (*The Strategist*, *The Vitality*, *The Guardian*).
- **Interactive 7-Node Skill Tree:** Peta progresi bercabang dengan validasi syarat (*prerequisite graph*) secara *server-side*.
- **Real-World Quest & Peer-Review:** Pengumpulan bukti praktik nyata yang divalidasi oleh pengguna lain dengan sistem konsensus (2 *Approve* = Lulus + XP).
- **RPG Gamification:** Sistem XP, Leveling otomatis, *Badge*, *Quest Log*, dan Leaderboard Top 10.

## Prasyarat Sistem
- PHP >= 8.2 (dengan ekstensi `pdo_pgsql` aktif)
- Composer
- Node.js >= 18 & NPM
- Akun/Database **Supabase** (PostgreSQL)

## Cara Instalasi & Menjalankan Lokal

1. **Clone repository**
   ```bash
   git clone <url-repository-kamu>
   cd lifequest-rpg
   ```

2. **Instal dependency PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi file `.env`**
   Salin file `.env.example` menjadi `.env`, lalu buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Buka file `.env` dan sesuaikan koneksi database **Supabase (Session Pooler)**:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=postgres.<project-ref-kamu>
   DB_PASSWORD=<password-database-kamu>
   ```

4. **Jalankan Migrasi, Seeder & Storage Link**
   Perintah ini akan membuat 6 tabel utama, mengisi 3 *Skill Tree* (21 node), dan membuat 2 akun demo siap pakai:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **Jalankan Server Pengembangan**
   Buka 2 terminal terpisah dan jalankan:
   ```bash
   # Terminal 1 (Backend Laravel)
   php artisan serve

   # Terminal 2 (Frontend Vite / Tailwind)
   npm run dev
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

## Akun Demo (Untuk Pengujian & Presentasi)
Gunakan 2 akun ini di *browser* berbeda (atau mode *Incognito*) untuk mencoba alur **Submit Quest → Peer-Review → Naik Level**:
- **Akun Pemula:** `pemula@lifequest.test` | Password: `password`
- **Akun Senior (Sudah lulus beberapa Node):** `senior@lifequest.test` | Password: `password`