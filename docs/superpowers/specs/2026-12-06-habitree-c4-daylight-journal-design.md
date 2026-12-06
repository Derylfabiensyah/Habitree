# Habitree — Desain Produk & UI/UX: Warm Daylight Journal (C4 + C4.1)

**Tanggal:** 6 Desember 2026  
**Status:** Disetujui untuk Implementasi  
**Referensi Figma:** [Habitree — Non-RPG UI Explorations](https://www.figma.com/design/K42gWCAiP3JZRMB73NhYyd) (Desktop `C4` & Mobile `C4.1`)

---

## 1. Tujuan Perubahan
Mengubah **Habitree** dari tema Dark RPG (*Adventurer, Guild Hall, Boss, Lv. X, Peer-Review wajib 2 Approve*) menjadi pengalaman **Warm Daylight Journal** yang ramah untuk anak muda usia 17–25 tahun:
- **100% Solo-Friendly:** Tidak ada lagi antrean wajib 2 *Approve* yang membuat pengguna solo macet di langkah pertama.
- **Check-in Harian 5 Detik:** Fokus pada 3 kebiasaan utama (pola tidur `< 23:30`, pengeluaran terkendali, dan 1 aksi hijau harian).
- **Maskot Hidup:** Pohon Habitree 3D bereaksi langsung terhadap status check-in harian pengguna (`🙁` menunggu saat belum check-in → `^ ◡ ^` segar & ceria setelah check-in).
- **Komunitas Non-Blocking:** *Guild Hall* bertransformasi menjadi **Lingkar Apresiasi**, tempat siapa saja bisa memberi semangat (`+5 Poin Apresiasi`) tanpa tombol *Reject*.

---

## 2. Sistem Visual & Brand (Warm Daylight Journal)

### 2.1 Palet Warna
| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `--bg-paper` | `#FAF6EE` | Latar belakang utama halaman (kertas jurnal hangat) |
| `--bg-card` | `#FFFFFF` | Permukaan kartu utama, modal, dan sidebar |
| `--bg-soft` | `#F4EFE6` | Permukaan sekunder, badge netral, langkah terkunci |
| `--border-warm` | `#E5DDD0` | Garis tepi kartu, pembatas sidebar, dan input |
| `--text-ink` | `#1C1917` | Teks utama dan judul |
| `--text-muted` | `#57534E` | Teks sekunder, label, dan deskripsi |
| `--accent-green` | `#15803D` | Aksi utama, status aktif, tombol CTA, aksen brand |
| `--accent-green-soft` | `#DCFCE7` | Badge selesai, progress fill lembut, chip aktif |
| `--accent-terracotta` | `#C2410C` | Aksen sekunder hangat (streak, sorotan apresiasi) |
| `--mascot-backdrop` | `#ECFDF5` | Latar panel maskot & badge ikon logo |

### 2.2 Tipografi & Copywriting
- **Font:** `Plus Jakarta Sans` (400, 500, 600, 700, 800) dengan *fallback* sistem yang bersih.
- **Aturan Copywriting (Zero-RPG):** Tidak menggunakan kata *Adventurer, Guild Hall, Boss, Lv. X, Character Sheet, Quest*. Diganti dengan istilah hangat sehari-hari: **Hari Ini, Jalur Tumbuh, Lingkar Apresiasi, Jurnal & Sertifikat, Poin Tumbuh, Langkah Puncak (Capstone)**.

---

## 3. Sistem Logo (Opsi 1 Hybrid)
Menggunakan turunan siluet langsung dari maskot 3D Habitree agar tajam di ukuran kecil maupun besar:
1. **Logo Sidebar & Header (`habitree-mark.svg`):**  
   - Lokasi: `public/images/logo/habitree-mark.svg`
   - Bentuk: Siluet datar pohon dengan tajuk bulat hijau (`#15803D`), tangan cabang terangkat, batang cokelat hangat berakar (tanpa kaki/tas), dan ekspresi mungil `^ ◡ ^` di atas latar `#ECFDF5` bersudut membulat.
   - Dipakai berukuran `36×36px` (sidebar/header) disandingkan dengan wordmark **Habitree**.
2. **Favicon Tab Browser (`habitree-favicon.svg`):**  
   - Lokasi: `public/images/logo/habitree-favicon.svg`
   - Versi disederhanakan tanpa detail wajah agar tetap terbaca jelas pada ukuran `16×16px` dan `32×32px`.

---

## 4. Sistem Maskot 3D Pixar-Style
Maskot pohon 3D bergaya Pixar (*clay/soft 3D*) dengan batang berakar (tanpa dua kaki dan tanpa tas) dan wajah mungil minimalis di batang:
1. **Kondisi Sudah Check-in (`habitree-happy.jpg`):**  
   - Lokasi: `public/images/mascot/habitree-happy.jpg`
   - Visual: Tajuk hijau segar, tangan cabang terangkat ceria, ekspresi wajah `^ ◡ ^`.
   - Tampil juga di halaman Landing (`welcome`), Auth, Onboarding, dan Sertifikat Digital.
2. **Kondisi Belum Check-in Hari Ini (`habitree-waiting.jpg`):**  
   - Lokasi: `public/images/mascot/habitree-waiting.jpg`
   - Visual: Struktur pohon identik, warna tajuk sage lembut sedikit meredup, tangan cabang turun rileks, ekspresi wajah `🙁` (mata titik + mulut melengkung ke bawah).

---

## 5. Arsitektur Tata Letak: Desktop C4 & Mobile C4.1

### 5.1 Desktop C4 (`md` ke atas)
- **Fixed Left Sidebar (`256px`):** Logo `habitree-mark.svg` + `Habitree`, 4 menu navigasi utama (*Hari Ini*, *Jalur Tumbuh*, *Lingkar Apresiasi*, *Jurnal & Sertifikat*), kartu ringkas pengguna (nama, fokus kebiasaan, Poin Tumbuh), dan tombol Keluar.
- **Area Konten (`#FAF6EE`):** Grid Bento responsif (12 kolom) dengan ruang napas lega (`max-w-6xl`).

### 5.2 Mobile C4.1 (`< md`)
- **Top Bar + Hamburger Drawer:** Header ringkas menampilkan logo + tombol menu untuk profil cepat, pengaturan akun, dan Keluar.
- **Fixed Bottom Tab Bar:** 4 tab utama (*Hari Ini*, *Jalur*, *Lingkar*, *Jurnal*) untuk akses satu ibu jari.
- **Bottom Sheet Detail Langkah:** Di halaman *Jalur Tumbuh*, detail langkah dan form unggah refleksi terbuka sebagai *slide-up bottom sheet* di mobile dan modal/drawer rapi di desktop.

### 5.3 Pemetaan 5 Halaman Utama
1. **Hari Ini (`/dashboard`):** Sapaan harian + Kartu Maskot Hidup (Bento 5 col) + Form Check-in 5 Detik 3 Kebiasaan (Bento 7 col) + Kartu Jalur Tumbuh Aktif (7 col) + Konsistensi 7 Hari & Sekilas Lingkar Apresiasi (5 col).
2. **Jalur Tumbuh (`/skill-trees/{slug?}`):** Pemilih 3 topik (*Literasi Keuangan*, *Gaya Hidup Sehat*, *Aksi Hijau & Sosial*), progres `X/7 langkah`, daftar 7 langkah berurutan (Node 7 = *Langkah Puncak / Capstone*), dan form refleksi yang **langsung selesai seketika**.
3. **Lingkar Apresiasi (`/lingkar`):** Umpan refleksi yang dibagikan anggota lain (`shared_to_circle = true`), filter topik, tombol cepat isi pesan semangat, dan aksi **Kirim Apresiasi (+5 Poin)** tanpa tombol *Reject*.
4. **Jurnal & Sertifikat (`/profile` & `/profile/certificates/{slug}`):** Ringkasan fokus kebiasaan, Poin Tumbuh, streak, kartu progres 3 topik beserta akses Sertifikat Digital (saat 7/7 selesai), riwayat check-in harian, log langkah selesai, dan 10 anggota paling aktif.
5. **Auth & Onboarding (`/`, `/login`, `/register`, `/onboarding`):** Tampilan Warm Daylight dengan maskot `habitree-happy.jpg` dan kuis 5 pertanyaan penentu fokus awal.

---

## 6. Alur Inti & Skema Data
- **Tabel `daily_checkins` (Migrasi Aditif):**
  - `id`, `user_id` (FK cascade), `checked_in_date` (date), `sleep_ok` (bool), `finance_ok` (bool), `green_ok` (bool), `note` (varchar 300 nullable), `points_awarded` (unsigned int), `timestamps`, `unique(user_id, checked_in_date)`.
  - Aturan poin: `+10 Poin Tumbuh` per kebiasaan yang dicentang hari ini (hanya selisih positif yang ditambahkan saat pengguna memperbarui check-in di hari yang sama agar tidak terjadi *double-award*).
- **Kolom `submissions.shared_to_circle` (boolean, default `true`):**
  - Setiap pengumpulan langkah pada node yang prasyaratnya sudah terpenuhi (`SkillTreeService::canUserSubmitNode`) langsung berstatus `approved` dan memberikan `xp_reward` secara instan.
  - Jika `shared_to_circle = true`, refleksi otomatis muncul di **Lingkar Apresiasi** untuk diberi semangat oleh anggota lain (`+5 Poin Apresiasi` per apresiasi unik, anti *self-appreciation* & anti *double-appreciation*).
