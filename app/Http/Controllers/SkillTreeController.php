<?php

namespace App\Http\Controllers;

use App\Models\SkillTree;
use App\Services\GamificationService;
use App\Services\SkillTreeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillTreeController extends Controller
{
    /**
     * Tampilkan peta 7 node bercabang untuk Skill Tree aktif dan navigasi 3 topik.
     */
    public function index(
        Request $request,
        SkillTreeService $skillTreeService,
        GamificationService $gamification,
        ?SkillTree $skillTree = null
    ): View|RedirectResponse {
        $user = $request->user();

        // Arahkan user baru ke kuis Character Creation terlebih dahulu
        if (! $user->has_completed_quiz) {
            return redirect()->route('onboarding.quiz');
        }

        $skillTrees = SkillTree::query()->orderBy('id')->get();

        // Jika tidak ada slug di URL, pilih Skill Tree sesuai primary_class user
        if ($skillTree === null) {
            $preferredSlug = $gamification->mapClassToTreeSlug((string) $user->primary_class);
            $skillTree = $skillTrees->firstWhere('slug', $preferredSlug) ?? $skillTrees->firstOrFail();
        }

        $nodes = $skillTreeService->getTreeWithUserStatus($skillTree, $user);
        $treeProgress = $skillTreeService->getTreeProgressCounts($user);

        // Cek apakah seluruh 7 node (termasuk Node 7 Boss) pada Skill Tree aktif sudah APPROVED
        $isTreeMastered = $nodes->isNotEmpty()
            && $nodes->every(fn ($node) => $node->user_status === 'APPROVED');

        // Cari Skill Tree lain yang belum tamat untuk tombol pintasan lanjutan
        $nextIncompleteTree = $skillTrees->first(function (SkillTree $tree) use ($skillTree, $treeProgress) {
            return $tree->id !== $skillTree->id && ($treeProgress[$tree->id] ?? 0) < 7;
        });

        return view('skill-trees.show', [
            'skillTrees' => $skillTrees,
            'activeTree' => $skillTree,
            'nodes' => $nodes,
            'treeProgress' => $treeProgress,
            'isTreeMastered' => $isTreeMastered,
            'nextIncompleteTree' => $nextIncompleteTree,
            'xpProgress' => $gamification->getXpProgress((int) $user->xp),
        ]);
    }
}
