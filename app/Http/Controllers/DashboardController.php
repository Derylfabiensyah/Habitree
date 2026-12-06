<?php

namespace App\Http\Controllers;

use App\Models\SkillTree;
use App\Models\Submission;
use App\Services\DailyCheckinService;
use App\Services\GamificationService;
use App\Services\SkillTreeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama "Hari Ini" (Bento C4 / C4.1) dengan maskot hidup dan check-in 5 detik.
     */
    public function index(
        Request $request,
        DailyCheckinService $checkinService,
        SkillTreeService $skillTreeService,
        GamificationService $gamification
    ): View|RedirectResponse {
        $user = $request->user();

        if (! $user->has_completed_quiz) {
            return redirect()->route('onboarding.quiz');
        }

        $checkinSummary = $checkinService->getSummaryForUser($user);

        $skillTrees = SkillTree::query()->orderBy('id')->get();
        $preferredSlug = $gamification->mapClassToTreeSlug((string) $user->primary_class);
        $activeTree = $skillTrees->firstWhere('slug', $preferredSlug) ?? $skillTrees->firstOrFail();

        $activeNodes = $skillTreeService->getTreeWithUserStatus($activeTree, $user);
        $treeProgress = $skillTreeService->getTreeProgressCounts($user);

        $nextNode = $activeNodes->first(fn ($node) => in_array($node->user_status, ['UNLOCKED', 'REJECTED'], true));
        $activeCompletedCount = $activeNodes->where('user_status', 'APPROVED')->count();
        $totalCompletedSteps = array_sum($treeProgress);

        // Sekilas Lingkar Apresiasi (3 refleksi terbaru dari anggota lain, eager loaded)
        $recentCircleEntries = Submission::query()
            ->where('status', Submission::STATUS_APPROVED)
            ->where('shared_to_circle', true)
            ->where('user_id', '!=', $user->id)
            ->with(['user', 'node.skillTree'])
            ->latest()
            ->limit(3)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'checkinSummary' => $checkinSummary,
            'skillTrees' => $skillTrees,
            'activeTree' => $activeTree,
            'activeNodes' => $activeNodes,
            'activeCompletedCount' => $activeCompletedCount,
            'nextNode' => $nextNode,
            'treeProgress' => $treeProgress,
            'totalCompletedSteps' => $totalCompletedSteps,
            'recentCircleEntries' => $recentCircleEntries,
            'xpProgress' => $gamification->getXpProgress((int) $user->xp),
        ]);
    }
}
