<?php

namespace App\Services;

use App\Models\PeerReview;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GamificationService
{
    public const REVIEWER_XP_REWARD = 15;

    public const APPRECIATION_POINTS_REWARD = 5;

    public const CONSENSUS_THRESHOLD = 2;

    /**
     * Hitung level RPG dari total XP menggunakan rumus PRD:
     * level = floor(sqrt(xp / 100)) + 1.
     */
    public function calculateLevel(int $xp): int
    {
        return (int) floor(sqrt(max(0, $xp) / 100)) + 1;
    }

    /**
     * Hitung detail batas XP level saat ini dan persentase menuju level berikutnya.
     *
     * @return array{current_xp: int, level: int, floor_xp: int, next_level_xp: int, xp_into_level: int, xp_needed: int, percentage: int}
     */
    public function getXpProgress(int $xp): array
    {
        $safeXp = max(0, $xp);
        $level = $this->calculateLevel($safeXp);
        $floorXp = (int) (pow($level - 1, 2) * 100);
        $nextLevelXp = (int) (pow($level, 2) * 100);
        $xpNeeded = max(1, $nextLevelXp - $floorXp);
        $xpIntoLevel = max(0, $safeXp - $floorXp);
        $percentage = (int) min(100, max(0, round(($xpIntoLevel / $xpNeeded) * 100)));

        return [
            'current_xp' => $safeXp,
            'level' => $level,
            'floor_xp' => $floorXp,
            'next_level_xp' => $nextLevelXp,
            'xp_into_level' => $xpIntoLevel,
            'xp_needed' => $xpNeeded,
            'percentage' => $percentage,
        ];
    }

    /**
     * Tambahkan XP ke user, hitung ulang level, dan laporkan apakah user naik level.
     *
     * @return array{leveled_up: bool, old_level: int, new_level: int, xp_added: int}
     */
    public function awardXp(User $user, int $amount): array
    {
        $oldLevel = max(1, (int) $user->level);
        $newXp = max(0, (int) $user->xp + $amount);
        $newLevel = $this->calculateLevel($newXp);

        $user->xp = $newXp;
        $user->level = $newLevel;
        $user->save();

        return [
            'leveled_up' => $newLevel > $oldLevel,
            'old_level' => $oldLevel,
            'new_level' => $newLevel,
            'xp_added' => $amount,
        ];
    }

    /**
     * Daftar 5 pertanyaan kuis Character Creation dengan bobot skor per Class.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getQuizQuestions(): array
    {
        return [
            [
                'id' => 'q1',
                'question' => 'Tantangan harian apa yang paling ingin kamu taklukkan dalam 30 hari ke depan?',
                'options' => [
                    [
                        'key' => 'a',
                        'label' => 'Mengatur uang bulanan agar tidak habis sebelum akhir bulan',
                        'weights' => ['The Strategist' => 3, 'The Vitality' => 0, 'The Guardian' => 1],
                    ],
                    [
                        'key' => 'b',
                        'label' => 'Memperbaiki pola tidur, energi tubuh, dan fokus belajar/kerja',
                        'weights' => ['The Strategist' => 0, 'The Vitality' => 3, 'The Guardian' => 1],
                    ],
                    [
                        'key' => 'c',
                        'label' => 'Mengurangi sampah harian dan memberi dampak sosial nyata',
                        'weights' => ['The Strategist' => 0, 'The Vitality' => 1, 'The Guardian' => 3],
                    ],
                ],
            ],
            [
                'id' => 'q2',
                'question' => 'Saat mendapat waktu luang 1 jam di akhir pekan, aktivitas mana yang paling menarik bagimu?',
                'options' => [
                    [
                        'key' => 'a',
                        'label' => 'Mengevaluasi catatan keuangan atau merancang target tabungan',
                        'weights' => ['The Strategist' => 3, 'The Vitality' => 1, 'The Guardian' => 0],
                    ],
                    [
                        'key' => 'b',
                        'label' => 'Olahraga ringan, meal-prep sehat, atau detoks gadget',
                        'weights' => ['The Strategist' => 0, 'The Vitality' => 3, 'The Guardian' => 1],
                    ],
                    [
                        'key' => 'c',
                        'label' => 'Membereskan barang guna ulang atau membantu kegiatan warga',
                        'weights' => ['The Strategist' => 1, 'The Vitality' => 0, 'The Guardian' => 3],
                    ],
                ],
            ],
            [
                'id' => 'q3',
                'question' => 'Kebiasaan kecil mana yang paling sering membuatmu merasa bersalah saat ini?',
                'options' => [
                    [
                        'key' => 'a',
                        'label' => 'Sering jajan impulsif atau checkout promo tanpa rencana',
                        'weights' => ['The Strategist' => 3, 'The Vitality' => 0, 'The Guardian' => 0],
                    ],
                    [
                        'key' => 'b',
                        'label' => 'Sering begadang scrolling layar dan kurang minum air putih',
                        'weights' => ['The Strategist' => 0, 'The Vitality' => 3, 'The Guardian' => 0],
                    ],
                    [
                        'key' => 'c',
                        'label' => 'Masih sering pakai plastik sekali pakai atau menyisakan makanan',
                        'weights' => ['The Strategist' => 0, 'The Vitality' => 0, 'The Guardian' => 3],
                    ],
                ],
            ],
            [
                'id' => 'q4',
                'question' => 'Peran apa yang paling cocok menggambarkan gaya hidup impianmu?',
                'options' => [
                    [
                        'key' => 'a',
                        'label' => 'Pengambil keputusan taktis yang siap menghadapi situasi darurat',
                        'weights' => ['The Strategist' => 3, 'The Vitality' => 1, 'The Guardian' => 0],
                    ],
                    [
                        'key' => 'b',
                        'label' => 'Pribadi bugar dengan stamina tinggi dan pikiran jernih sepanjang hari',
                        'weights' => ['The Strategist' => 0, 'The Vitality' => 3, 'The Guardian' => 1],
                    ],
                    [
                        'key' => 'c',
                        'label' => 'Penjaga bumi yang menginspirasi kepedulian di komunitas sekitar',
                        'weights' => ['The Strategist' => 1, 'The Vitality' => 0, 'The Guardian' => 3],
                    ],
                ],
            ],
            [
                'id' => 'q5',
                'question' => 'Jika berhasil menuntaskan satu jalur hingga Langkah Puncak (Capstone), pencapaian mana yang paling berarti bagimu saat ini?',
                'options' => [
                    [
                        'key' => 'a',
                        'label' => 'Punya Rencana Finansial 1 Tahun dan dana darurat yang aman',
                        'weights' => ['The Strategist' => 3, 'The Vitality' => 0, 'The Guardian' => 0],
                    ],
                    [
                        'key' => 'b',
                        'label' => 'Punya rutinitas harian ideal yang bikin produktif tanpa burnout',
                        'weights' => ['The Strategist' => 0, 'The Vitality' => 3, 'The Guardian' => 0],
                    ],
                    [
                        'key' => 'c',
                        'label' => 'Berhasil mengajak orang terdekat ikut menjalani aksi hijau & sosial',
                        'weights' => ['The Strategist' => 0, 'The Vitality' => 0, 'The Guardian' => 3],
                    ],
                ],
            ],
        ];
    }

    /**
     * Hitung hasil weighted scoring kuis 5 pertanyaan menjadi Starter Class & slug Skill Tree.
     *
     * @param  array<string, string>  $answers
     * @return array{primary_class: string, tree_slug: string, scores: array<string, int>}
     */
    public function evaluateQuiz(array $answers): array
    {
        $scores = [
            'The Strategist' => 0,
            'The Vitality' => 0,
            'The Guardian' => 0,
        ];

        // Akumulasi bobot skor berdasarkan pilihan jawaban setiap pertanyaan
        foreach ($this->getQuizQuestions() as $question) {
            $selectedKey = $answers[$question['id']] ?? null;
            foreach ($question['options'] as $option) {
                if ($option['key'] === $selectedKey) {
                    foreach ($option['weights'] as $className => $weight) {
                        $scores[$className] += $weight;
                    }
                    break;
                }
            }
        }

        arsort($scores);
        $primaryClass = (string) array_key_first($scores);

        return [
            'primary_class' => $primaryClass,
            'tree_slug' => $this->mapClassToTreeSlug($primaryClass),
            'scores' => $scores,
        ];
    }

    /**
     * Petakan nama RPG Class ke slug Skill Tree yang sesuai.
     */
    public function mapClassToTreeSlug(string $className): string
    {
        return match ($className) {
            'The Strategist' => 'literasi-keuangan',
            'The Vitality' => 'gaya-hidup-sehat',
            'The Guardian' => 'aksi-hijau-sosial',
            default => 'literasi-keuangan',
        };
    }

    /**
     * Berikan apresiasi hangat pada refleksi anggota lain di Lingkar Apresiasi.
     * - Tidak memblokir progres pemilik langkah (non-blocking).
     * - Anti self-appreciation & anti double-appreciation.
     * - Pemberi apresiasi mendapat +5 Poin Tumbuh.
     *
     * @return array{points_awarded: int, leveled_up: bool}
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function giveAppreciation(
        Submission $submission,
        User $cheerleader,
        string $message
    ): array {
        return DB::transaction(function () use ($submission, $cheerleader, $message) {
            $lockedSubmission = Submission::query()
                ->whereKey($submission->id)
                ->with('peerReviews')
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSubmission->user_id === $cheerleader->id) {
                throw new AuthorizationException('Kamu tidak dapat memberi apresiasi pada refleksimu sendiri.');
            }

            if ($lockedSubmission->status !== Submission::STATUS_APPROVED || ! $lockedSubmission->shared_to_circle) {
                throw ValidationException::withMessages([
                    'submission' => 'Refleksi ini belum dibagikan ke Lingkar Apresiasi.',
                ]);
            }

            if ($lockedSubmission->peerReviews->contains('reviewer_id', $cheerleader->id)) {
                throw new AuthorizationException('Kamu sudah memberi apresiasi untuk refleksi ini.');
            }

            PeerReview::create([
                'submission_id' => $lockedSubmission->id,
                'reviewer_id' => $cheerleader->id,
                'decision' => PeerReview::DECISION_APPROVE,
                'feedback' => trim($message),
            ]);

            $reward = $this->awardXp($cheerleader, self::APPRECIATION_POINTS_REWARD);

            return [
                'points_awarded' => self::APPRECIATION_POINTS_REWARD,
                'leveled_up' => $reward['leveled_up'],
            ];
        });
    }

    /**
     * Proses aksi Peer-Review dengan aturan keamanan & konsensus komunitas:
     * - Anti self-review & anti double-review.
     * - Reviewer wajib sudah menyelesaikan (APPROVED) node terkait.
     * - Reviewer langsung mendapat +15 XP setiap kali menilai.
     * - Konsensus: >= 2 Approve -> submission lulus & pemilik dapat xp_reward;
     *   >= 2 Reject -> status menjadi rejected agar user dapat mengirim ulang.
     *
     * @return array{
     *     reviewer_xp_awarded: int,
     *     reviewer_leveled_up: bool,
     *     consensus_reached: bool,
     *     final_status: string,
     *     owner_leveled_up: bool,
     *     boss_cleared: bool,
     *     approve_count: int,
     *     reject_count: int
     * }
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function processPeerReview(
        Submission $submission,
        User $reviewer,
        string $decision,
        string $feedback
    ): array {
        return DB::transaction(function () use ($submission, $reviewer, $decision, $feedback) {
            // Kunci baris submission selama transaksi untuk mencegah race condition konsensus
            $lockedSubmission = Submission::query()
                ->whereKey($submission->id)
                ->with(['node', 'user', 'peerReviews'])
                ->lockForUpdate()
                ->firstOrFail();

            // 1. Anti self-review
            if ($lockedSubmission->user_id === $reviewer->id) {
                throw new AuthorizationException('Kamu tidak dapat me-review bukti quest milikmu sendiri.');
            }

            // 2. Pastikan submission masih berstatus pending
            if ($lockedSubmission->status !== Submission::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'submission' => 'Submission ini sudah selesai dinilai oleh komunitas.',
                ]);
            }

            // 3. Anti double-review oleh reviewer yang sama
            if ($lockedSubmission->peerReviews->contains('reviewer_id', $reviewer->id)) {
                throw new AuthorizationException('Kamu sudah memberikan review untuk submission ini.');
            }

            // 4. Reviewer wajib sudah lulus (APPROVED) pada node yang sama
            $hasMasteredNode = Submission::query()
                ->where('user_id', $reviewer->id)
                ->where('node_id', $lockedSubmission->node_id)
                ->where('status', Submission::STATUS_APPROVED)
                ->exists();

            if (! $hasMasteredNode) {
                throw new AuthorizationException('Kamu harus menyelesaikan quest ini terlebih dahulu sebelum me-review pemain lain.');
            }

            // Simpan review baru
            PeerReview::create([
                'submission_id' => $lockedSubmission->id,
                'reviewer_id' => $reviewer->id,
                'decision' => $decision,
                'feedback' => trim($feedback),
            ]);

            // Insentif +15 XP untuk reviewer
            $reviewerReward = $this->awardXp($reviewer, self::REVIEWER_XP_REWARD);

            // Hitung ulang total vote Approve dan Reject untuk logika konsensus
            $reviews = $lockedSubmission->peerReviews()->get();
            $approveCount = $reviews->where('decision', PeerReview::DECISION_APPROVE)->count();
            $rejectCount = $reviews->where('decision', PeerReview::DECISION_REJECT)->count();

            $consensusReached = false;
            $ownerLeveledUp = false;
            $bossCleared = false;
            $finalStatus = $lockedSubmission->status;

            if ($approveCount >= self::CONSENSUS_THRESHOLD) {
                $lockedSubmission->status = Submission::STATUS_APPROVED;
                $lockedSubmission->save();

                $ownerReward = $this->awardXp($lockedSubmission->user, (int) $lockedSubmission->node->xp_reward);
                $ownerLeveledUp = $ownerReward['leveled_up'];
                $bossCleared = (int) $lockedSubmission->node->node_number === 7;
                $consensusReached = true;
                $finalStatus = Submission::STATUS_APPROVED;
            } elseif ($rejectCount >= self::CONSENSUS_THRESHOLD) {
                $lockedSubmission->status = Submission::STATUS_REJECTED;
                $lockedSubmission->save();

                $consensusReached = true;
                $finalStatus = Submission::STATUS_REJECTED;
            }

            return [
                'reviewer_xp_awarded' => self::REVIEWER_XP_REWARD,
                'reviewer_leveled_up' => $reviewerReward['leveled_up'],
                'consensus_reached' => $consensusReached,
                'final_status' => $finalStatus,
                'owner_leveled_up' => $ownerLeveledUp,
                'boss_cleared' => $bossCleared,
                'approve_count' => $approveCount,
                'reject_count' => $rejectCount,
            ];
        });
    }
}
