<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeerReviewRequest;
use App\Models\PeerReview;
use App\Models\SkillTree;
use App\Models\Submission;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeerReviewController extends Controller
{
    /**
     * Tampilkan Lingkar Apresiasi: refleksi yang dibagikan anggota lain
     * dan belum diberi apresiasi oleh pengguna aktif (tanpa syarat mastery).
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $activeTopic = $request->query('topic');

        $skillTrees = SkillTree::query()->orderBy('id')->get();

        // Eager loading penuh agar bebas N+1 saat merender kartu Lingkar Apresiasi
        $feed = Submission::query()
            ->where('status', Submission::STATUS_APPROVED)
            ->where('shared_to_circle', true)
            ->where('user_id', '!=', $user->id)
            ->whereDoesntHave('peerReviews', function ($query) use ($user) {
                $query->where('reviewer_id', $user->id);
            })
            ->when($activeTopic, function ($query) use ($activeTopic) {
                $query->whereHas('node.skillTree', fn ($q) => $q->where('slug', $activeTopic));
            })
            ->with(['user', 'node.skillTree', 'peerReviews.reviewer'])
            ->latest()
            ->get();

        $appreciationsGivenCount = PeerReview::query()
            ->where('reviewer_id', $user->id)
            ->count();

        return view('reviews.index', [
            'queue' => $feed,
            'skillTrees' => $skillTrees,
            'activeTopic' => $activeTopic,
            'reviewsCount' => $appreciationsGivenCount,
            'reviewXpEarned' => $appreciationsGivenCount * GamificationService::APPRECIATION_POINTS_REWARD,
        ]);
    }

    /**
     * Kirim pesan semangat (+5 Poin Apresiasi) di Lingkar Apresiasi.
     */
    public function store(
        StorePeerReviewRequest $request,
        Submission $submission,
        GamificationService $gamification
    ): RedirectResponse {
        $result = $gamification->giveAppreciation(
            $submission,
            $request->user(),
            $request->validated('feedback')
        );

        $redirect = back()->with(
            'success',
            'Apresiasi terkirim! Kamu mendapat +'.$result['points_awarded'].' Poin Apresiasi.'
        );

        if ($result['leveled_up']) {
            $redirect->with('level_up', true);
        }

        return $redirect;
    }
}
