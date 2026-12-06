<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\DailyCheckin;
use App\Models\SkillTree;
use App\Models\Submission;
use App\Models\User;
use App\Services\DailyCheckinService;
use App\Services\GamificationService;
use App\Services\SkillTreeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan Jurnal & Pencapaian, 3 topik, riwayat check-in harian, log langkah, dan komunitas teraktif.
     */
    public function show(
        Request $request,
        SkillTreeService $skillTreeService,
        GamificationService $gamification,
        DailyCheckinService $checkinService
    ): View {
        $user = $request->user();

        $skillTrees = SkillTree::query()
            ->withCount('nodes')
            ->orderBy('id')
            ->get();

        $treeProgress = $skillTreeService->getTreeProgressCounts($user);
        $completedSlugs = $skillTreeService->getCompletedTreeSlugs($user);
        $checkinSummary = $checkinService->getSummaryForUser($user);

        $recentCheckins = DailyCheckin::query()
            ->where('user_id', $user->id)
            ->orderByDesc('checked_in_date')
            ->limit(14)
            ->get();

        // Eager load node, skillTree, dan peerReviews untuk Jurnal langkah bebas N+1
        $questLogs = Submission::query()
            ->where('user_id', $user->id)
            ->with(['node.skillTree', 'peerReviews.reviewer'])
            ->latest()
            ->get();

        // Komunitas Teraktif Top 10 berdasarkan Poin Tumbuh
        $leaderboard = User::query()
            ->orderByDesc('xp')
            ->orderByDesc('level')
            ->orderBy('id')
            ->limit(10)
            ->get();

        return view('profile.rpg', [
            'user' => $user,
            'xpProgress' => $gamification->getXpProgress((int) $user->xp),
            'skillTrees' => $skillTrees,
            'treeProgress' => $treeProgress,
            'completedSlugs' => $completedSlugs,
            'checkinSummary' => $checkinSummary,
            'recentCheckins' => $recentCheckins,
            'questLogs' => $questLogs,
            'leaderboard' => $leaderboard,
            'reviewsGivenCount' => $user->peerReviews()->count(),
        ]);
    }

    /**
     * Tampilkan Sertifikat Digital Habitree untuk Skill Tree yang telah ditamatkan (7/7).
     */
    public function certificate(
        Request $request,
        SkillTree $skillTree,
        SkillTreeService $skillTreeService
    ): View {
        $user = $request->user();
        $completedSlugs = $skillTreeService->getCompletedTreeSlugs($user);

        if (! in_array($skillTree->slug, $completedSlugs, true)) {
            abort(403, 'Selesaikan seluruh 7 node pada Skill Tree ini terlebih dahulu untuk membuka sertifikat.');
        }

        $skillTree->load(['nodes' => fn ($query) => $query->orderBy('node_number')]);

        $completedAt = Submission::query()
            ->where('user_id', $user->id)
            ->where('status', Submission::STATUS_APPROVED)
            ->whereIn('node_id', $skillTree->nodes->pluck('id'))
            ->latest('updated_at')
            ->value('updated_at') ?? now();

        return view('profile.certificate', [
            'user' => $user,
            'skillTree' => $skillTree,
            'completedAt' => $completedAt,
            'certificateCode' => sprintf('HT-%s-%04d', strtoupper(str_replace('-', '', $skillTree->slug)), $user->id),
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.rpg')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
