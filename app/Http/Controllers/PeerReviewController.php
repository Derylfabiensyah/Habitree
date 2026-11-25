<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeerReviewRequest;
use App\Models\PeerReview;
use App\Models\Submission;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeerReviewController extends Controller
{
    /**
     * Tampilkan Guild Hall dengan antrean cerdas:
     * hanya menampilkan submission pending milik orang lain pada node yang sudah diselesaikan reviewer.
     */
    public function index(Request $request): View
    {
        $reviewer = $request->user();

        $masteredNodeIds = Submission::query()
            ->where('user_id', $reviewer->id)
            ->where('status', Submission::STATUS_APPROVED)
            ->pluck('node_id')
            ->unique()
            ->values();

        // Eager loading penuh agar bebas N+1 saat merender kartu review
        $queue = Submission::query()
            ->where('status', Submission::STATUS_PENDING)
            ->where('user_id', '!=', $reviewer->id)
            ->whereIn('node_id', $masteredNodeIds)
            ->whereDoesntHave('peerReviews', function ($query) use ($reviewer) {
                $query->where('reviewer_id', $reviewer->id);
            })
            ->with(['user', 'node.skillTree', 'peerReviews.reviewer'])
            ->oldest()
            ->get();

        $reviewsCount = PeerReview::query()
            ->where('reviewer_id', $reviewer->id)
            ->count();

        return view('reviews.index', [
            'queue' => $queue,
            'masteredCount' => $masteredNodeIds->count(),
            'reviewsCount' => $reviewsCount,
            'reviewXpEarned' => $reviewsCount * GamificationService::REVIEWER_XP_REWARD,
        ]);
    }

    /**
     * Proses keputusan Approve/Reject beserta feedback wajib dan hitung konsensus.
     */
    public function store(
        StorePeerReviewRequest $request,
        Submission $submission,
        GamificationService $gamification
    ): RedirectResponse {
        $validated = $request->validated();

        $result = $gamification->processPeerReview(
            $submission,
            $request->user(),
            $validated['decision'],
            $validated['feedback']
        );

        $message = 'Review terkirim! Kamu mendapat +'.$result['reviewer_xp_awarded'].' XP.';
        if ($result['final_status'] === Submission::STATUS_APPROVED) {
            $message .= ' Konsensus tercapai (2 Approve) — Quest dinyatakan LULUS!';
        } elseif ($result['final_status'] === Submission::STATUS_REJECTED) {
            $message .= ' Konsensus tercapai (2 Reject) — Pemilik quest diminta mengirim ulang.';
        }

        $redirect = back()->with('success', $message);

        if ($result['reviewer_leveled_up']) {
            $redirect->with('level_up', true);
        }

        return $redirect;
    }
}
