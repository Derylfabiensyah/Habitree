<?php

namespace App\Services;

use App\Models\Node;
use App\Models\PeerReview;
use App\Models\SkillTree;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SkillTreeService
{
    /**
     * Ambil seluruh node pada sebuah Skill Tree beserta status progres user (bebas N+1).
     *
     * Algoritma DAG:
     * 1. Eager-load relasi prerequisite tiap node dalam 1 query.
     * 2. Ambil seluruh submission user untuk node-node tersebut beserta peerReviews-nya dalam 1 query.
     * 3. Tentukan status akhir setiap node: APPROVED, PENDING, REJECTED, UNLOCKED, atau LOCKED.
     */
    public function getTreeWithUserStatus(SkillTree $skillTree, User $user): Collection
    {
        // Eager loading prerequisites untuk menghindari query berulang di dalam loop
        $nodes = $skillTree->nodes()
            ->with('prerequisites')
            ->orderBy('node_number')
            ->get();

        $nodeIds = $nodes->pluck('id');

        // Ambil seluruh riwayat submission user pada tree ini dalam 1 batch query
        $submissions = Submission::query()
            ->where('user_id', $user->id)
            ->whereIn('node_id', $nodeIds)
            ->with(['peerReviews.reviewer'])
            ->orderByDesc('id')
            ->get();

        // Kumpulan ID node yang sudah berstatus APPROVED milik user
        $approvedNodeIds = $submissions
            ->where('status', Submission::STATUS_APPROVED)
            ->pluck('node_id')
            ->unique()
            ->values();

        $submissionsByNode = $submissions->groupBy('node_id');

        return $nodes->map(function (Node $node) use ($approvedNodeIds, $submissionsByNode) {
            $nodeSubmissions = $submissionsByNode->get($node->id, collect());
            $approvedSubmission = $nodeSubmissions->firstWhere('status', Submission::STATUS_APPROVED);
            $latestSubmission = $approvedSubmission ?? $nodeSubmissions->first();

            // Cek semua prerequisite node pada graf DAG
            $missingPrerequisites = $node->prerequisites
                ->filter(fn (Node $required) => ! $approvedNodeIds->contains($required->id))
                ->values();

            // Penentuan status node berdasarkan hierarki prioritas
            if ($approvedSubmission !== null) {
                $status = 'APPROVED';
            } elseif ($latestSubmission !== null && $latestSubmission->status === Submission::STATUS_PENDING) {
                $status = 'PENDING';
            } elseif ($missingPrerequisites->isNotEmpty()) {
                $status = 'LOCKED';
            } elseif ($latestSubmission !== null && $latestSubmission->status === Submission::STATUS_REJECTED) {
                $status = 'REJECTED';
            } else {
                $status = 'UNLOCKED';
            }

            $approveCount = 0;
            $rejectCount = 0;

            if ($latestSubmission !== null) {
                $approveCount = $latestSubmission->peerReviews
                    ->where('decision', PeerReview::DECISION_APPROVE)
                    ->count();
                $rejectCount = $latestSubmission->peerReviews
                    ->where('decision', PeerReview::DECISION_REJECT)
                    ->count();
            }

            $node->setAttribute('user_status', $status);
            $node->setAttribute('latest_submission', $latestSubmission);
            $node->setAttribute('missing_prerequisites', $missingPrerequisites);
            $node->setAttribute('approve_count', $approveCount);
            $node->setAttribute('reject_count', $rejectCount);

            return $node;
        });
    }

    /**
     * Validasi server-side (anti-bypass) apakah seluruh prerequisite node sudah lulus.
     */
    public function canUserSubmitNode(User $user, Node $node): bool
    {
        $requiredNodeIds = $node->prerequisites()->pluck('nodes.id');

        // Node akar (tanpa syarat) selalu terbuka untuk dikerjakan
        if ($requiredNodeIds->isEmpty()) {
            return true;
        }

        // Hitung jumlah prerequisite unik yang sudah berstatus APPROVED oleh user
        $approvedCount = Submission::query()
            ->where('user_id', $user->id)
            ->where('status', Submission::STATUS_APPROVED)
            ->whereIn('node_id', $requiredNodeIds)
            ->distinct('node_id')
            ->count('node_id');

        return $approvedCount === $requiredNodeIds->count();
    }

    /**
     * Ambil daftar slug Skill Tree yang seluruh node-nya (7/7) sudah diselesaikan user.
     *
     * @return array<int, string>
     */
    public function getCompletedTreeSlugs(User $user): array
    {
        $progressByTree = $this->getTreeProgressCounts($user);

        return SkillTree::query()
            ->withCount('nodes')
            ->get()
            ->filter(function (SkillTree $tree) use ($progressByTree) {
                $approvedCount = $progressByTree[$tree->id] ?? 0;

                return $tree->nodes_count > 0 && $approvedCount >= $tree->nodes_count;
            })
            ->pluck('slug')
            ->values()
            ->all();
    }

    /**
     * Hitung jumlah node yang sudah APPROVED per Skill Tree dalam 1 query agregat.
     *
     * @return array<int, int>
     */
    public function getTreeProgressCounts(User $user): array
    {
        return DB::table('submissions')
            ->join('nodes', 'submissions.node_id', '=', 'nodes.id')
            ->where('submissions.user_id', $user->id)
            ->where('submissions.status', Submission::STATUS_APPROVED)
            ->groupBy('nodes.skill_tree_id')
            ->select('nodes.skill_tree_id', DB::raw('COUNT(DISTINCT submissions.node_id) as approved_count'))
            ->pluck('approved_count', 'nodes.skill_tree_id')
            ->map(fn ($count) => (int) $count)
            ->all();
    }
}
