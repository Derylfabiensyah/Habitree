<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubmissionRequest;
use App\Models\Node;
use App\Models\Submission;
use App\Services\GamificationService;
use App\Services\SkillTreeService;
use Illuminate\Http\RedirectResponse;

class SubmissionController extends Controller
{
    /**
     * Simpan refleksi langkah Jalur Tumbuh dan langsung tandai selesai (solo-friendly),
     * dengan validasi anti-bypass prerequisite di backend.
     */
    public function store(
        StoreSubmissionRequest $request,
        Node $node,
        SkillTreeService $skillTreeService,
        GamificationService $gamification
    ): RedirectResponse {
        $user = $request->user();

        // Proteksi anti-bypass: tolak 403 jika prerequisite langkah belum selesai
        if (! $skillTreeService->canUserSubmitNode($user, $node)) {
            abort(403, 'Akses ditolak: selesaikan langkah prasyarat sebelumnya terlebih dahulu.');
        }

        // Cegah duplikasi jika langkah sudah diselesaikan
        $hasApproved = Submission::query()
            ->where('user_id', $user->id)
            ->where('node_id', $node->id)
            ->where('status', Submission::STATUS_APPROVED)
            ->exists();

        if ($hasApproved) {
            return back()->with('error', 'Langkah ini sudah kamu selesaikan.');
        }

        $imagePath = null;
        if ($request->hasFile('proof_image')) {
            $imagePath = $request->file('proof_image')->store('submissions', 'public');
        }

        Submission::create([
            'user_id' => $user->id,
            'node_id' => $node->id,
            'proof_text' => $request->validated('proof_text'),
            'proof_image_path' => $imagePath,
            'status' => Submission::STATUS_APPROVED,
            'shared_to_circle' => $request->boolean('shared_to_circle', true),
        ]);

        $reward = $gamification->awardXp($user, (int) $node->xp_reward);

        $redirect = back()->with(
            'success',
            "Langkah \"{$node->title}\" selesai! Kamu mendapat +{$node->xp_reward} Poin Tumbuh."
        );

        if ($reward['leveled_up']) {
            $redirect->with('level_up', true);
        }

        if ((int) $node->node_number === 7) {
            $redirect->with('boss_cleared', true);
        }

        return $redirect;
    }
}
