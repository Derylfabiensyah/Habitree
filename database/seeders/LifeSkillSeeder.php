<?php

namespace Database\Seeders;

use App\Models\Node;
use App\Models\SkillTree;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LifeSkillSeeder extends Seeder
{
    /**
     * Seed 3 Skill Trees (21 Nodes with branching DAG prerequisites) and 2 demo accounts.
     */
    public function run(): void
    {
        $treesData = [
            [
                'slug' => 'literasi-keuangan',
                'title' => 'Literasi Keuangan',
                'class_name' => 'The Strategist',
                'accent_color' => 'amber',
                'description' => 'Kuasai arus kas, kendalikan pengeluaran impulsif, bangun dana darurat, dan rancang kebebasan finansialmu.',
                'nodes' => [
                    1 => [
                        'title' => 'Audit Pengeluaran',
                        'description' => 'Menyadari ke mana perginya uang setiap hari adalah langkah awal kendali finansial.',
                        'quest_prompt' => 'Catat seluruh pengeluaranmu selama 3 hari berturut-turut (makan, transport, jajan, langganan). Unggah foto catatan atau ringkasan kategori pengeluaran terbesar kamu.',
                        'xp_reward' => 100,
                    ],
                    2 => [
                        'title' => 'Anggaran 50/30/20',
                        'description' => 'Membagi pemasukan menjadi 50% kebutuhan, 30% keinginan, dan 20% tabungan/investasi.',
                        'quest_prompt' => 'Buat rancangan alokasi anggaran bulanan versi 50/30/20 berdasarkan uang saku atau gajimu saat ini, lalu tuliskan nominal atau persentase realisasinya.',
                        'xp_reward' => 150,
                    ],
                    3 => [
                        'title' => 'Deteksi Latte Factor',
                        'description' => 'Pengeluaran kecil berulang seperti kopi kekinian atau ongkir sering menggerus tabungan tanpa terasa.',
                        'quest_prompt' => 'Identifikasi 2 kebiasaan jajan/pengeluaran kecil mingguan yang bisa dipangkas, hitung total penghematannya dalam 1 bulan, dan unggah bukti komitmen pengalihannya.',
                        'xp_reward' => 150,
                    ],
                    4 => [
                        'title' => 'Target Dana Darurat',
                        'description' => 'Dana darurat melindungi dirimu dari utang konsumtif saat kondisi tak terduga terjadi.',
                        'quest_prompt' => 'Hitung kebutuhan pokok bulananmu dan tentukan target dana darurat minimal (3x pengeluaran pokok). Pindahkan setoran perdana ke rekening/kantong terpisah dan unggah buktinya.',
                        'xp_reward' => 200,
                    ],
                    5 => [
                        'title' => 'Tantangan No-Spend Day',
                        'description' => 'Melatih otot pengendalian diri dengan menjalani hari tanpa transaksi konsumtif sama sekali.',
                        'quest_prompt' => 'Jalani minimal 2 hari dalam seminggu dengan pengeluaran Rp 0 untuk hal non-esensial (bawa bekal & air minum sendiri). Ceritakan strategi bertahanmu dan unggah foto bekalmu.',
                        'xp_reward' => 200,
                    ],
                    6 => [
                        'title' => 'Kenali Risiko Investasi',
                        'description' => 'Pahami profil risiko serta perbedaan instrumen aman (RDPU/deposito) vs agresif (saham/kripto) sebelum berinvestasi.',
                        'quest_prompt' => 'Bandingkan 3 instrumen investasi legal (OJK) dari sisi imbal hasil, likuiditas, dan risikonya, lalu tentukan instrumen yang paling cocok dengan tujuan keuanganmu.',
                        'xp_reward' => 200,
                    ],
                    7 => [
                        'title' => 'Blueprint 1 Tahun',
                        'description' => 'Misi Boss: Satukan seluruh keterampilan finansial menjadi peta jalan keuangan pribadi 12 bulan ke depan.',
                        'quest_prompt' => 'Susun dokumen/catatan Financial Blueprint 1 Tahun berisi target tabungan, batas anggaran bulanan, dana darurat, dan rencana pengembangan aset. Unggah ringkasan atau fotonya.',
                        'xp_reward' => 350,
                    ],
                ],
            ],
            [
                'slug' => 'gaya-hidup-sehat',
                'title' => 'Gaya Hidup Sehat & Fokus',
                'class_name' => 'The Vitality',
                'accent_color' => 'cyan',
                'description' => 'Optimalkan energi tubuh, kualitas tidur, nutrisi harian, dan ketajaman fokus di tengah rutinitas padat.',
                'nodes' => [
                    1 => [
                        'title' => 'Audit Pola Tidur',
                        'description' => 'Tidur cukup adalah fondasi pemulihan fisik, kestabilan emosi, dan daya ingat.',
                        'quest_prompt' => 'Catat jam tidur dan jam bangunmu selama 3 hari terakhir beserta skor kesegaran saat bangun (1-10). Identifikasi penyebab terbesar tidur larut malam.',
                        'xp_reward' => 100,
                    ],
                    2 => [
                        'title' => 'Hidrasi Harian',
                        'description' => 'Dehidrasi ringan menurunkan fokus hingga 20% dan memicu kelelahan palsu.',
                        'quest_prompt' => 'Penuhi target minimal 2 liter air putih hari ini. Siapkan botol minum di meja kerja/kuliah dan unggah foto botol serta log jam minummu.',
                        'xp_reward' => 150,
                    ],
                    3 => [
                        'title' => 'Piring Gizi Seimbang',
                        'description' => 'Kombinasi karbohidrat kompleks, protein, dan serat menjaga energi tetap stabil tanpa sugar crash.',
                        'quest_prompt' => 'Siapkan 1 porsi makan utama dengan komposisi seimbang (karbohidrat, protein, sayur/buah). Unggah foto piring makananmu dan jelaskan nutrisinya.',
                        'xp_reward' => 150,
                    ],
                    4 => [
                        'title' => 'Peregangan 5 Menit',
                        'description' => 'Duduk terlalu lama membuat otot leher dan punggung kaku serta menghambat sirkulasi darah.',
                        'quest_prompt' => 'Lakukan sesi peregangan leher, bahu, dan punggung selama minimal 5 menit di sela aktivitas. Tuliskan gerakan yang kamu lakukan atau unggah foto ruang gerakmu.',
                        'xp_reward' => 200,
                    ],
                    5 => [
                        'title' => 'Detoks Layar Pra-Tidur',
                        'description' => 'Cahaya biru layar menekan produksi melatonin dan membuat kualitas tidur memburuk.',
                        'quest_prompt' => 'Matikan/jauhkan ponsel dan laptop 45 menit sebelum tidur malam ini, ganti dengan membaca buku atau journaling. Unggah foto buku/jurnal atau catatan pengalamanmu.',
                        'xp_reward' => 200,
                    ],
                    6 => [
                        'title' => 'Fokus Teknik Pomodoro',
                        'description' => 'Bekerja dalam blok fokus 25 menit diikuti jeda 5 menit mencegah kelelahan mental.',
                        'quest_prompt' => 'Selesaikan minimal 2 siklus Pomodoro (2x25 menit fokus penuh tanpa notifikasi) untuk belajar atau menyelesaikan tugas. Catat hasil yang berhasil kamu selesaikan.',
                        'xp_reward' => 200,
                    ],
                    7 => [
                        'title' => 'Rutinitas Ideal',
                        'description' => 'Misi Boss: Rangkai kebiasaan tidur, nutrisi, gerak, dan fokus menjadi protokol harian yang berkelanjutan.',
                        'quest_prompt' => 'Jalani 1 hari penuh dengan protokol Rutinitas Ideal (bangun teratur, hidrasi, makan seimbang, peregangan, 2 blok Pomodoro, dan detoks layar malam). Laporkan log harimu secara lengkap.',
                        'xp_reward' => 350,
                    ],
                ],
            ],
            [
                'slug' => 'aksi-hijau-sosial',
                'title' => 'Aksi Hijau & Sosial',
                'class_name' => 'The Guardian',
                'accent_color' => 'emerald',
                'description' => 'Ciptakan dampak nyata bagi bumi dan lingkungan sosial melalui aksi hijau sederhana dan kepedulian komunitas.',
                'nodes' => [
                    1 => [
                        'title' => 'Audit Sampah Pribadi',
                        'description' => 'Mengenali jenis sampah yang paling sering kita hasilkan membantu memutus sumber limbah harian.',
                        'quest_prompt' => 'Amati seluruh sampah yang kamu hasilkan dalam 24 jam (plastik kemasan, tisu, sisa makanan). Tuliskan 3 penyumbang sampah terbanyak dan ide penggantinya.',
                        'xp_reward' => 100,
                    ],
                    2 => [
                        'title' => 'Starter Pack Anti-Plastik',
                        'description' => 'Membawa tas belanja, tumbler, dan alat makan lipat memangkas puluhan plastik sekali pakai setiap bulan.',
                        'quest_prompt' => 'Kemas Starter Pack Anti-Plastik (tas kain, botol minum/tumbler, dan kotak/sendok guna ulang) di tas harianmu. Unggah fotonya dan gunakan saat beraktivitas hari ini.',
                        'xp_reward' => 150,
                    ],
                    3 => [
                        'title' => 'Pilah Sampah Dasar',
                        'description' => 'Memisahkan sampah organik dan anorganik memudahkan proses daur ulang dan komposting.',
                        'quest_prompt' => 'Siapkan minimal 2 wadah terpisah di kamar/rumah (organik vs anorganik/daur ulang) dan pilah sampahmu hari ini. Unggah foto hasil pemilahannya.',
                        'xp_reward' => 150,
                    ],
                    4 => [
                        'title' => 'Hemat Energi Harian',
                        'description' => 'Mengurangi konsumsi listrik standby dan pemakaian air berlebih menurunkan jejak karbon rumah tangga.',
                        'quest_prompt' => 'Lakukan audit listrik/air di ruanganmu: cabut charger yang tidak terpakai, matikan lampu siang hari, dan atur AC secara bijak. Laporkan perkiraan penghematanmu.',
                        'xp_reward' => 200,
                    ],
                    5 => [
                        'title' => 'Nol Sampah Makanan',
                        'description' => 'Food waste menyumbang emisi metana besar di TPA padahal bisa dicegah dari piring kita sendiri.',
                        'quest_prompt' => 'Habiskan seluruh makanan yang kamu ambil/masak hari ini tanpa tersisa (zero food waste) atau olah sisa bahan menjadi menu baru. Unggah foto piring bersihmu.',
                        'xp_reward' => 200,
                    ],
                    6 => [
                        'title' => 'Aksi Sosial Mikro',
                        'description' => 'Perubahan besar dimulai dari empati kecil kepada orang-orang di sekitar kita.',
                        'quest_prompt' => 'Lakukan 1 aksi kebaikan nyata hari ini (berbagi makanan, membantu tetangga/teman, atau mengapresiasi pekerja kebersihan/driver). Ceritakan momen dan dampaknya.',
                        'xp_reward' => 200,
                    ],
                    7 => [
                        'title' => 'Kampanye Mini',
                        'description' => 'Misi Boss: Tularkan semangat ramah lingkungan dan kepedulian sosial ke lingkaran terdekatmu.',
                        'quest_prompt' => 'Buat dan bagikan konten edukasi/ajakan aksi hijau (poster singkat, story media sosial, atau diskusi kecil dengan 2+ teman) lalu unggah bukti tangkapan layar/fotonya.',
                        'xp_reward' => 350,
                    ],
                ],
            ],
        ];

        // Relasi DAG bercabang per Skill Tree:
        // Node 2 -> [1], Node 3 -> [1], Node 4 -> [2], Node 5 -> [2, 3], Node 6 -> [3], Node 7 -> [4, 5, 6]
        $prerequisiteMap = [
            2 => [1],
            3 => [1],
            4 => [2],
            5 => [2, 3],
            6 => [3],
            7 => [4, 5, 6],
        ];

        $seededNodesByTree = [];

        foreach ($treesData as $treeData) {
            $tree = SkillTree::updateOrCreate(
                ['slug' => $treeData['slug']],
                [
                    'title' => $treeData['title'],
                    'class_name' => $treeData['class_name'],
                    'accent_color' => $treeData['accent_color'],
                    'description' => $treeData['description'],
                ]
            );

            $nodesByNumber = [];
            foreach ($treeData['nodes'] as $nodeNumber => $nodeData) {
                $node = Node::updateOrCreate(
                    [
                        'skill_tree_id' => $tree->id,
                        'node_number' => $nodeNumber,
                    ],
                    [
                        'title' => $nodeData['title'],
                        'description' => $nodeData['description'],
                        'quest_prompt' => $nodeData['quest_prompt'],
                        'xp_reward' => $nodeData['xp_reward'],
                    ]
                );
                $nodesByNumber[$nodeNumber] = $node;
            }

            foreach ($prerequisiteMap as $nodeNumber => $requiredNumbers) {
                $requiredIds = collect($requiredNumbers)
                    ->map(fn (int $reqNum) => $nodesByNumber[$reqNum]->id)
                    ->all();

                $nodesByNumber[$nodeNumber]->prerequisites()->sync($requiredIds);
            }

            $seededNodesByTree[$tree->slug] = $nodesByNumber;
        }

        // Demo Account 1: Pemula (Level 1, 0 XP)
        User::updateOrCreate(
            ['email' => 'pemula@habitree.test'],
            [
                'name' => 'Pemula Adventurer',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'xp' => 0,
                'level' => 1,
                'primary_class' => null,
                'has_completed_quiz' => false,
            ]
        );

        // Demo Account 2: Senior (Sudah lulus Node 1-3 di semua Skill Tree agar siap demo Peer-Review)
        $senior = User::updateOrCreate(
            ['email' => 'senior@habitree.test'],
            [
                'name' => 'Senior Strategist',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'xp' => 1200,
                'level' => 4, // floor(sqrt(1200 / 100)) + 1 = 4
                'primary_class' => 'The Strategist',
                'has_completed_quiz' => true,
            ]
        );

        foreach ($seededNodesByTree as $slug => $nodesByNumber) {
            foreach ([1, 2, 3] as $completedNum) {
                $node = $nodesByNumber[$completedNum];

                Submission::firstOrCreate(
                    [
                        'user_id' => $senior->id,
                        'node_id' => $node->id,
                        'status' => Submission::STATUS_APPROVED,
                    ],
                    [
                        'proof_text' => "Bukti praktik terselesaikan untuk {$node->title} ({$slug}) oleh Senior Strategist.",
                        'proof_image_path' => null,
                    ]
                );
            }
        }

        // Demo Account 3: Menengah / Sedang (Level 3, 750 XP, lulus Node 1-2 di semua Skill Tree)
        $sedang = User::updateOrCreate(
            ['email' => 'sedang@habitree.test'],
            [
                'name' => 'Explorer Menengah',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'xp' => 750,
                'level' => 3, // floor(sqrt(750 / 100)) + 1 = 3
                'primary_class' => 'The Vitality',
                'has_completed_quiz' => true,
            ]
        );

        foreach ($seededNodesByTree as $slug => $nodesByNumber) {
            foreach ([1, 2] as $completedNum) {
                $node = $nodesByNumber[$completedNum];

                Submission::firstOrCreate(
                    [
                        'user_id' => $sedang->id,
                        'node_id' => $node->id,
                        'status' => Submission::STATUS_APPROVED,
                    ],
                    [
                        'proof_text' => "Bukti praktik terselesaikan untuk {$node->title} ({$slug}) oleh Explorer Menengah.",
                        'proof_image_path' => null,
                    ]
                );
            }
        }

        // Demo Account 4: Boss Challenger (Level 6, 3000 XP, lulus Node 1-6 di semua Skill Tree, tinggal Boss Node 7)
        $bossReady = User::updateOrCreate(
            ['email' => 'bossready@habitree.test'],
            [
                'name' => 'Boss Challenger',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'xp' => 3000,
                'level' => 6, // floor(sqrt(3000 / 100)) + 1 = 6
                'primary_class' => 'The Guardian',
                'has_completed_quiz' => true,
            ]
        );

        foreach ($seededNodesByTree as $slug => $nodesByNumber) {
            foreach ([1, 2, 3, 4, 5, 6] as $completedNum) {
                $node = $nodesByNumber[$completedNum];

                Submission::firstOrCreate(
                    [
                        'user_id' => $bossReady->id,
                        'node_id' => $node->id,
                        'status' => Submission::STATUS_APPROVED,
                    ],
                    [
                        'proof_text' => "Bukti praktik terselesaikan untuk {$node->title} ({$slug}) oleh Boss Challenger.",
                        'proof_image_path' => null,
                    ]
                );
            }
        }

        // Demo Account 5 & 6: Mentor Alpha & Mentor Beta (Level 7, 4050 XP, tamat Node 1-7 di semua Skill Tree)
        $mentors = [
            [
                'email' => 'mentor1@habitree.test',
                'name' => 'Mentor Alpha',
                'primary_class' => 'The Strategist',
            ],
            [
                'email' => 'mentor2@habitree.test',
                'name' => 'Mentor Beta',
                'primary_class' => 'The Vitality',
            ],
        ];

        foreach ($mentors as $mentorData) {
            $mentor = User::updateOrCreate(
                ['email' => $mentorData['email']],
                [
                    'name' => $mentorData['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'xp' => 4050,
                    'level' => 7, // floor(sqrt(4050 / 100)) + 1 = 7
                    'primary_class' => $mentorData['primary_class'],
                    'has_completed_quiz' => true,
                ]
            );

            foreach ($seededNodesByTree as $slug => $nodesByNumber) {
                foreach ([1, 2, 3, 4, 5, 6, 7] as $completedNum) {
                    $node = $nodesByNumber[$completedNum];

                    Submission::firstOrCreate(
                        [
                            'user_id' => $mentor->id,
                            'node_id' => $node->id,
                            'status' => Submission::STATUS_APPROVED,
                        ],
                        [
                            'proof_text' => "Bukti praktik terselesaikan untuk {$node->title} ({$slug}) oleh {$mentorData['name']}.",
                            'proof_image_path' => null,
                        ]
                    );
                }
            }
        }
    }
}
