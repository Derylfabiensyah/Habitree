<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubmissionRequest;
use App\Models\Node;
use App\Models\Submission;
use App\Services\SkillTreeService;
use Illuminate\Http\RedirectResponse;

class SubmissionController extends Controller
{
    /**
     * Simpan bukti quest user dengan validasi anti-bypass prerequisite di backend.
     */
    public function store(
        StoreSubmissionRequest $request,
        Node $node,
        SkillTreeService $skillTreeService
    ): RedirectResponse {
        $user = $request->user();

        // Proteksi anti-bypass: tolak 403 jika prerequisite node belum lulus
        if (! $skillTreeService->canUserSubmitNode($user, $node)) {
            abort(403, 'Akses ditolak: kamu harus menyelesaikan seluruh node prasyarat terlebih dahulu.');
        }

        // Cegah duplikasi pengumpulan saat quest sudah pending atau sudah lulus
        $hasActiveOrApproved = Submission::query()
            ->where('user_id', $user->id)
            ->where('node_id', $node->id)
            ->whereIn('status', [Submission::STATUS_PENDING, Submission::STATUS_APPROVED])
            ->exists();

        if ($hasActiveOrApproved) {
            return back()->with('error', 'Quest ini sedang menunggu review atau sudah kamu selesaikan.');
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
            'status' => Submission::STATUS_PENDING,
        ]);

        return back()->with('success', "Bukti quest \"{$node->title}\" berhasil dikirim! Menunggu 2 validasi komunitas di Guild Hall.");
    }
}
