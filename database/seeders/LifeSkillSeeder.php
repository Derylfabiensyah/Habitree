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
                'description' => 'Bangun fondasi finansial mandiri: kelola arus kas mingguan, pangkas kebocoran gaya hidup, siapkan dana darurat, dan pahami instrumen investasi sebelum lulus atau berkarier.',
                'nodes' => [
                    1 => [
                        'title' => 'Audit Arus Kas Mingguan',
                        'description' => 'Langkah pertama kebebasan finansial adalah mengetahui secara objektif ke mana perginya setiap rupiah dalam satu minggu penuh.',
                        'quest_prompt' => 'Catat seluruh pemasukan dan pengeluaranmu selama 7 hari penuh (termasuk biaya makan, transportasi, langganan digital, dan jajan impulsif). Kelompokkan dalam 3 kategori terbesar dan unggah ringkasan atau foto catatanmu.',
                        'xp_reward' => 100,
                    ],
                    2 => [
                        'title' => 'Anggaran 50/30/20',
                        'description' => 'Kerangka alokasi penghasilan atau uang bulanan yang terstruktur: 50% kebutuhan pokok, 30% gaya hidup, dan 20% tabungan atau investasi.',
                        'quest_prompt' => 'Susun rencana anggaran bulanan 50/30/20 berdasarkan pemasukan atau uang bulananmu saat ini. Sertakan rincian nominal tiap pos dan evaluasi pos mana yang paling rawan membengkak.',
                        'xp_reward' => 150,
                    ],
                    3 => [
                        'title' => 'Analisis Kebutuhan vs Keinginan',
                        'description' => 'Di usia produktif, tekanan FOMO dan promo e-commerce sering mengaburkan batas antara kebutuhan esensial dan keinginan sesaat.',
                        'quest_prompt' => 'Tinjau 5 transaksi non-pokok terakhirmu, klasifikasikan mana yang murni keinginan, lalu hitung potensi penghematan bulanan jika 2 kebiasaan konsumtif tersebut dipangkas atau dialihkan.',
                        'xp_reward' => 150,
                    ],
                    4 => [
                        'title' => 'Target Dana Darurat',
                        'description' => 'Dana darurat adalah jaring pengaman agar kondisi tak terduga (laptop rusak, sakit, atau transisi kerja) tidak memaksamu berutang konsumtif.',
                        'quest_prompt' => 'Hitung rata-rata biaya hidup esensialmu per bulan dan tetapkan target dana darurat minimal (3x pengeluaran pokok). Pindahkan setoran perdana ke rekening atau kantong terpisah dan unggah bukti komitmennya.',
                        'xp_reward' => 200,
                    ],
                    5 => [
                        'title' => 'Tantangan No-Spend Weekend',
                        'description' => 'Menguji kontrol diri finansial di akhir pekan—waktu di mana pengeluaran impulsif untuk nongkrong dan hiburan paling sering terjadi.',
                        'quest_prompt' => 'Jalani 1 akhir pekan (Sabtu–Minggu) tanpa pengeluaran konsumtif di luar kebutuhan pokok yang sudah direncanakan. Tuliskan strategi alternatif aktivitas produktif/hemat yang kamu lakukan.',
                        'xp_reward' => 200,
                    ],
                    6 => [
                        'title' => 'Perbandingan Instrumen Investasi Dasar',
                        'description' => 'Memilih instrumen yang tepat dimulai dari memahami profil risiko, imbal hasil realistis, likuiditas, serta legalitas OJK.',
                        'quest_prompt' => 'Bandingkan minimal 3 instrumen investasi dasar berizin OJK (misalnya Reksa Dana Pasar Uang, Deposito Berjangka, dan SBN/Obligasi Ritel) dari sisi return, likuiditas, dan risikonya, lalu pilih yang paling sesuai dengan tujuan jangka pendekmu.',
                        'xp_reward' => 200,
                    ],
                    7 => [
                        'title' => 'Rencana Finansial 1 Tahun',
                        'description' => 'Misi Capstone: Rangkai seluruh strategi arus kas, dana darurat, dan investasi menjadi peta jalan keuangan pribadi untuk 12 bulan ke depan.',
                        'quest_prompt' => 'Susun dokumen atau ringkasan Rencana Finansial 1 Tahun yang memuat target pemasukan/tabungan, batas anggaran bulanan, progres dana darurat, serta target aset. Unggah ringkasan terstruktur atau foto dokumennya.',
                        'xp_reward' => 350,
                    ],
                ],
            ],
            [
                'slug' => 'gaya-hidup-sehat',
                'title' => 'Gaya Hidup Sehat & Fokus',
                'class_name' => 'The Vitality',
                'accent_color' => 'cyan',
                'description' => 'Jaga performa fisik dan ketajaman kognitif di tengah padatnya kuliah, magang, atau kerja lewat manajemen tidur, nutrisi, detoks digital, dan Deep Work.',
                'nodes' => [
                    1 => [
                        'title' => 'Audit Ritme Sirkadian & Tidur',
                        'description' => 'Kualitas tidur menentukan stabilitas fokus, regulasi emosi, dan daya serap memori jauh lebih besar daripada sekadar begadang mengejar deadline.',
                        'quest_prompt' => 'Catat jam tidur, jam bangun, durasi tidur, dan tingkat kesegaran pagi (skala 1–10) selama 3 hari berturut-turut. Identifikasi 1 pemicu utama gangguan ritme tidurmu dan rencana perbaikannya.',
                        'xp_reward' => 100,
                    ],
                    2 => [
                        'title' => 'Target Hidrasi Harian',
                        'description' => 'Dehidrasi ringan sering disalahartikan sebagai rasa lelah atau lapar palsu dan menurunkan konsentrasi saat belajar maupun bekerja.',
                        'quest_prompt' => 'Penuhi target hidrasi minimal 2 liter air putih dalam 1 hari penuh tanpa minuman berpemanis berlebih. Unggah foto botol minummu beserta log waktu konsumsi dari pagi hingga malam.',
                        'xp_reward' => 150,
                    ],
                    3 => [
                        'title' => 'Komposisi Nutrisi Harian',
                        'description' => 'Asupan tinggi gula dan karbohidrat sederhana memicu energy crash di siang hari; komposisi seimbang menjaga energi tetap stabil.',
                        'quest_prompt' => 'Rancang dan konsumsi minimal 2 kali makan utama hari ini dengan komposisi seimbang (karbohidrat kompleks, protein cukup, dan serat/sayur). Unggah foto piring makanmu dan jelaskan komposisi nutrisinya.',
                        'xp_reward' => 150,
                    ],
                    4 => [
                        'title' => 'Mobilitas & Pemulihan Fisik',
                        'description' => 'Duduk berjam-jam di depan laptop menurunkan mobilitas tulang belakang, leher, dan kualitas sirkulasi darah.',
                        'quest_prompt' => 'Lakukan sesi latihan fisik atau mobilitas aktif selama minimal 20 menit (stretching terstruktur, jalan cepat, atau bodyweight workout). Catat jenis latihan, durasi, dan efeknya ke tubuhmu.',
                        'xp_reward' => 200,
                    ],
                    5 => [
                        'title' => 'Digital Detox 4 Jam',
                        'description' => 'Paparan notifikasi dan short-form content terus-menerus memecah rentang perhatian dan memperparah kelelahan mental.',
                        'quest_prompt' => 'Lakukan Digital Detox selama 4 jam penuh di luar jam tidur (nonaktifkan media sosial/notifikasi hiburan dan jauhkan ponsel dari jangkauan). Ceritakan aktivitas pengganti yang kamu lakukan dan perubahan fokus yang terasa.',
                        'xp_reward' => 200,
                    ],
                    6 => [
                        'title' => 'Sesi Deep Work 90 Menit',
                        'description' => 'Kemampuan bekerja dalam fokus mendalam tanpa distraksi selama 90 menit adalah keunggulan kompetitif utama mahasiswa dan profesional muda.',
                        'quest_prompt' => 'Jalankan 1 sesi Deep Work selama 90 menit penuh tanpa berpindah tab hiburan atau mengecek ponsel untuk menyelesaikan 1 tugas prioritas tinggi (skripsi, proyek, atau belajar materi berat). Laporkan output konkret yang berhasil diselesaikan.',
                        'xp_reward' => 200,
                    ],
                    7 => [
                        'title' => 'Rutinitas Produktif Mingguan',
                        'description' => 'Misi Capstone: Integrasikan manajemen tidur, nutrisi, gerak fisik, detoks digital, dan Deep Work menjadi sistem kerja mingguan yang berkelanjutan.',
                        'quest_prompt' => 'Rancang dan jalani jadwal Rutinitas Produktif Mingguan (mencakup jam tidur konsisten, blok Deep Work, jadwal olahraga, dan waktu bebas layar), lalu unggah log evaluasi hasil eksekusinya.',
                        'xp_reward' => 350,
                    ],
                ],
            ],
            [
                'slug' => 'aksi-hijau-sosial',
                'title' => 'Aksi Hijau & Sosial',
                'class_name' => 'The Guardian',
                'accent_color' => 'emerald',
                'description' => 'Terjemahkan kepedulian lingkungan dan sosial menjadi tindakan terukur—dari efisiensi sumber daya pribadi hingga kampanye kesadaran di komunitas.',
                'nodes' => [
                    1 => [
                        'title' => 'Audit Sampah Sekali Pakai',
                        'description' => 'Mengukur jejak limbah plastik dan kemasan sekali pakai pribadi adalah langkah awal untuk memangkas konsumsi yang tidak efisien.',
                        'quest_prompt' => 'Catat seluruh sampah sekali pakai yang kamu hasilkan selama 48 jam (gelas kopi plastik, kantong belanja, kemasan pesan-antar, alat makan plastik). Identifikasi 3 penyumbang terbanyak dan alternatif realistisnya.',
                        'xp_reward' => 100,
                    ],
                    2 => [
                        'title' => 'Perlengkapan Guna Ulang Harian',
                        'description' => 'Membawa tumbler, tas lipat, dan wadah makan sendiri memangkas puluhan limbah sekali pakai setiap bulan sekaligus menghemat biaya.',
                        'quest_prompt' => 'Siapkan perlengkapan guna ulang harian di tasmu (tumbler, tas belanja lipat, dan alat makan/wadah) lalu gunakan saat beraktivitas di luar rumah hari ini. Unggah fotonya beserta bukti penggunaannya.',
                        'xp_reward' => 150,
                    ],
                    3 => [
                        'title' => 'Pemilahan Limbah Rumah Tangga',
                        'description' => 'Limbah yang tercampur kehilangan nilai daur ulangnya; pemilahan dari sumber memudahkan pengolahan organik maupun anorganik.',
                        'quest_prompt' => 'Siapkan sistem pemilahan minimal 2–3 kategori di kos/rumah (organik, plastik/kertas daur ulang, dan residu) dan terapkan selama 2 hari. Unggah foto wadah terpisah dan hasil pemilahannya.',
                        'xp_reward' => 150,
                    ],
                    4 => [
                        'title' => 'Efisiensi Energi & Air',
                        'description' => 'Konsumsi listrik standby, pendingin ruangan berlebihan, dan pemborosan air berdampak langsung pada emisi karbon serta tagihan bulanan.',
                        'quest_prompt' => 'Lakukan audit efisiensi energi dan air di kamar/rumahmu (cabut perangkat standby, optimalkan pencahayaan alami, dan atur suhu AC/pemakaian air secara bijak). Laporkan langkah konkret dan perkiraan penghematannya.',
                        'xp_reward' => 200,
                    ],
                    5 => [
                        'title' => 'Zero Food Waste',
                        'description' => 'Sisa makanan yang terbuang menyumbang emisi gas metana di TPA dan membuang sumber daya produksi pangan secara percuma.',
                        'quest_prompt' => 'Terapkan komitmen Zero Food Waste selama 2 hari berturut-turut: rencanakan porsi makan dengan tepat, habiskan tanpa sisa, atau olah ulang bahan makanan berlebih. Unggah foto bukti dan evaluasimu.',
                        'xp_reward' => 200,
                    ],
                    6 => [
                        'title' => 'Aksi Sosial & Berbagi ke Sekitar',
                        'description' => 'Kepekaan sosial membangun empati nyata melalui kontribusi langsung kepada orang-orang atau komunitas di sekitar kita.',
                        'quest_prompt' => 'Lakukan 1 aksi sosial nyata yang berdampak langsung (berbagi makanan layak, mendonasikan barang/buku layak pakai, membantu rekan/tetangga, atau terlibat kegiatan relawan mikro). Dokumentasikan aksi dan refleksi singkatnya.',
                        'xp_reward' => 200,
                    ],
                    7 => [
                        'title' => 'Kampanye Kesadaran Lingkungan',
                        'description' => 'Misi Capstone: Perluas dampak kebiasaan hijau dengan mengedukasi dan mengajak lingkungan terdekatmu mengambil langkah nyata.',
                        'quest_prompt' => 'Buat dan publikasikan materi kampanye kesadaran lingkungan (infografis, utas edukasi, atau ajakan aksi hijau di media sosial/komunitas kampus/kerja) yang disertai data/tips aplikatif, lalu unggah tangkapan layarnya.',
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
