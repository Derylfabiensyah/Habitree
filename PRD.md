# PRD.md - Product Requirements Document (LifeQuest: Life-Skill RPG)

## 1. Ringkasan Produk
**LifeQuest** adalah aplikasi web *gamified self-improvement* yang mengubah latihan *life skills* sehari-hari (keuangan, kesehatan, gaya hidup, lingkungan, sosial) menjadi sistem progresi ala *game* RPG. Pengguna menyelesaikan tantangan praktik nyata (*Quest*) untuk membuka cabang *Skill Tree*, dan setiap bukti praktik divalidasi oleh komunitas (*Peer-Review*).

## 2. Target Pengguna
- Pelajar, mahasiswa, dan masyarakat umum (non-IT) yang ingin membangun kebiasaan baik sehari-hari secara terstruktur dan menyenangkan.

## 3. Topik & Konten Utama (3 Skill Tree x 7 Node)
1. **Literasi Keuangan (*Class: The Strategist* - Tema Keuangan & Gaya Hidup)**
   - Node 1: Audit Pengeluaran
   - Node 2: Anggaran 50/30/20 (Syarat: Node 1)
   - Node 3: Deteksi Latte Factor (Syarat: Node 1)
   - Node 4: Target Dana Darurat (Syarat: Node 2)
   - Node 5: Tantangan No-Spend Day (Syarat: Node 2 & 3)
   - Node 6: Kenali Risiko Investasi (Syarat: Node 3)
   - Node 7 (Boss): Blueprint 1 Tahun (Syarat: Node 4, 5, 6)

2. **Gaya Hidup Sehat & Fokus (*Class: The Vitality* - Tema Kesehatan, Pendidikan & Gaya Hidup)**
   - Node 1: Audit Pola Tidur
   - Node 2: Hidrasi Harian (Syarat: Node 1)
   - Node 3: Piring Gizi Seimbang (Syarat: Node 1)
   - Node 4: Peregangan 5 Menit (Syarat: Node 2)
   - Node 5: Detoks Layar Pra-Tidur (Syarat: Node 2 & 3)
   - Node 6: Fokus Teknik Pomodoro (Syarat: Node 3)
   - Node 7 (Boss): Rutinitas Ideal (Syarat: Node 4, 5, 6)

3. **Aksi Hijau & Sosial (*Class: The Guardian* - Tema Lingkungan & Sosial)**
   - Node 1: Audit Sampah Pribadi
   - Node 2: Starter Pack Anti-Plastik (Syarat: Node 1)
   - Node 3: Pilah Sampah Dasar (Syarat: Node 1)
   - Node 4: Hemat Energi Harian (Syarat: Node 2)
   - Node 5: Nol Sampah Makanan (Syarat: Node 2 & 3)
   - Node 6: Aksi Sosial Mikro (Syarat: Node 3)
   - Node 7 (Boss): Kampanye Mini (Syarat: Node 4, 5, 6)

## 4. Ruang Lingkup Fitur MVP (Target Deadline: 30 Desember 2026)
Fitur-fitur di bawah ini **wajib selesai dan bebas bug** untuk presentasi lomba:
1. **Autentikasi & Onboarding:**
   - Register, Login, Logout (Laravel Breeze).
   - Kuis 5 pertanyaan penentu *Starter Class* (*weighted scoring*) + tombol "Lewati / Pilih Manual".
2. **Peta Skill Tree Interaktif:**
   - Navigasi 3 *Skill Tree* dengan visualisasi 7 node bercabang dan garis penghubung syarat.
   - 4 status node: `LOCKED`, `UNLOCKED`, `PENDING`, `APPROVED`.
   - Modal detail *Quest* (deskripsi manfaat, instruksi misi, XP reward).
3. **Pengumpulan Bukti Quest (*Submission*):**
   - Form kirim bukti berupa teks penjelasan dan/atau upload foto (maks. 2MB, JPG/PNG/WebP).
   - Validasi *server-side* bahwa semua *prerequisite* node sudah lulus.
   - Fitur kirim ulang (*resubmit*) jika status `REJECTED` beserta tampilan catatan *feedback*.
4. **Sistem Peer-Review (Validasi Komunitas):**
   - Antrean review cerdas: hanya menampilkan tugas dari node yang sudah diselesaikan oleh *reviewer* dan bukan tugas miliknya sendiri.
   - Aksi `Approve` atau `Reject` wajib disertai komentar *feedback*.
   - **Logika Konsensus:** 2 *Approve* = Lulus (dapat XP + *unlock* node berikutnya); 2 *Reject* = Revisi.
   - Insentif +15 XP untuk *reviewer* setiap kali menyelesaikan 1 review.
5. **Gamifikasi, Profil & Leaderboard:**
   - Status Bar (Level & XP Progress Bar) dengan rumus `level = floor(sqrt(xp / 100)) + 1`.
   - Profil RPG (*Character Sheet*), *Quest Log*, 3 *Badge* (terbuka jika tamat 7 node per topik), dan Leaderboard Top 10 XP.
   - Akun Demo (Seeder): 1 Akun Pemula & 1 Akun Senior untuk keperluan demo *live peer-review*.

## 5. Fitur Masa Depan (Post-MVP / Di Luar Cakupan Lomba)
- Notifikasi *real-time* (WebSocket/Pusher) saat tugas di-review.
- Sistem *Daily Streak* dan *Daily Quest* acak.
- Pembuatan *Skill Tree* kustom oleh komunitas/mentor.
- Integrasi *Storage Cloud* penuh (Supabase Storage / S3) & *Social Login* (Google OAuth).

## 6. Skema Database (6 Tabel Utama)
- `users`: id, name, email, password, xp, level, primary_class, has_completed_quiz
- `skill_trees`: id, slug, title, class_name, accent_color, description
- `nodes`: id, skill_tree_id, node_number, title, description, quest_prompt, xp_reward
- `node_prerequisites`: node_id, required_node_id *(Composite PK)*
- `submissions`: id, user_id, node_id, proof_text, proof_image_path, status
- `peer_reviews`: id, submission_id, reviewer_id, decision, feedback *(Unique: submission_id + reviewer_id)*