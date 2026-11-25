<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOnboardingQuizRequest;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    /**
     * Tampilkan halaman kuis Character Creation (5 pertanyaan) + opsi pilih manual.
     */
    public function show(Request $request, GamificationService $gamification): View
    {
        $classes = [
            [
                'name' => 'The Strategist',
                'topic' => 'Literasi Keuangan',
                'accent' => 'amber',
                'description' => 'Ahli mengatur anggaran, memangkas pengeluaran bocor, dan membangun dana darurat.',
            ],
            [
                'name' => 'The Vitality',
                'topic' => 'Gaya Hidup Sehat & Fokus',
                'accent' => 'cyan',
                'description' => 'Penjaga stamina tubuh, pola tidur berkualitas, hidrasi, dan fokus mendalam.',
            ],
            [
                'name' => 'The Guardian',
                'topic' => 'Aksi Hijau & Sosial',
                'accent' => 'emerald',
                'description' => 'Pelopor kebiasaan ramah lingkungan, minim sampah, dan kepedulian sosial.',
            ],
        ];

        return view('onboarding.quiz', [
            'questions' => $gamification->getQuizQuestions(),
            'classes' => $classes,
            'user' => $request->user(),
        ]);
    }

    /**
     * Simpan hasil kuis (weighted scoring) atau pilihan Class manual ke profil user.
     */
    public function store(StoreOnboardingQuizRequest $request, GamificationService $gamification): RedirectResponse
    {
        $validated = $request->validated();

        if ($validated['mode'] === 'manual') {
            $primaryClass = $validated['primary_class'];
            $treeSlug = $gamification->mapClassToTreeSlug($primaryClass);
        } else {
            $result = $gamification->evaluateQuiz($validated['answers']);
            $primaryClass = $result['primary_class'];
            $treeSlug = $result['tree_slug'];
        }

        $user = $request->user();
        $user->primary_class = $primaryClass;
        $user->has_completed_quiz = true;
        $user->save();

        return redirect()
            ->route('skill-trees.show', $treeSlug)
            ->with('success', "Selamat datang, {$primaryClass}! Skill Tree pertamamu sudah siap ditaklukkan.");
    }
}
