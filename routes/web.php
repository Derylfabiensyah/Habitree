<?php

use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PeerReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkillTreeController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    // Character Creation Onboarding Quiz
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding.quiz');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    // Interactive Skill Tree & Dashboard
    Route::get('/dashboard', [SkillTreeController::class, 'index'])->name('dashboard');
    Route::get('/skill-trees/{skillTree:slug?}', [SkillTreeController::class, 'index'])->name('skill-trees.show');

    // Quest Proof Submissions
    Route::post('/nodes/{node}/submissions', [SubmissionController::class, 'store'])->name('submissions.store');

    // Guild Hall (Community Peer-Review)
    Route::get('/guild-hall', [PeerReviewController::class, 'index'])->name('reviews.index');
    Route::post('/guild-hall/{submission}/review', [PeerReviewController::class, 'store'])->name('reviews.store');

    // RPG Profile, Badges, Quest Log & Leaderboard + Breeze Account Settings
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.rpg');
    Route::get('/profile/certificates/{skillTree:slug}', [ProfileController::class, 'certificate'])->name('profile.certificate');
    Route::get('/profile/settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
