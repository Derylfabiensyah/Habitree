<?php

use App\Http\Controllers\DailyCheckinController;
use App\Http\Controllers\DashboardController;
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
    // Kuis Fokus Kebiasaan Awal
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding.quiz');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    // Beranda Hari Ini (Maskot Hidup + Check-in 5 Detik)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/check-ins/today', [DailyCheckinController::class, 'store'])->name('checkins.today.store');

    // Jalur Tumbuh 7 Langkah
    Route::get('/skill-trees/{skillTree:slug?}', [SkillTreeController::class, 'index'])->name('skill-trees.show');
    Route::post('/nodes/{node}/submissions', [SubmissionController::class, 'store'])->name('submissions.store');

    // Lingkar Apresiasi (Komunitas Non-Blocking)
    Route::get('/lingkar', [PeerReviewController::class, 'index'])->name('reviews.index');
    Route::redirect('/guild-hall', '/lingkar');
    Route::post('/lingkar/{submission}/apresiasi', [PeerReviewController::class, 'store'])->name('reviews.store');

    // Jurnal, Sertifikat Digital & Pengaturan Akun
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.rpg');
    Route::get('/profile/certificates/{skillTree:slug}', [ProfileController::class, 'certificate'])->name('profile.certificate');
    Route::get('/profile/settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
