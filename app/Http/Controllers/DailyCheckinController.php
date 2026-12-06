<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDailyCheckinRequest;
use App\Services\DailyCheckinService;
use Illuminate\Http\RedirectResponse;

class DailyCheckinController extends Controller
{
    /**
     * Simpan check-in harian 5 detik (tidur, keuangan, aksi hijau).
     */
    public function store(
        StoreDailyCheckinRequest $request,
        DailyCheckinService $checkinService
    ): RedirectResponse {
        $result = $checkinService->recordToday(
            $request->user(),
            $request->boolean('sleep_ok'),
            $request->boolean('finance_ok'),
            $request->boolean('green_ok'),
            $request->validated('note')
        );

        $message = $result['points_added'] > 0
            ? "Check-in hari ini tersimpan! Pohonmu makin segar (+{$result['points_added']} Poin Tumbuh)."
            : 'Check-in hari ini berhasil diperbarui!';

        $redirect = back()->with('success', $message);

        if ($result['leveled_up']) {
            $redirect->with('level_up', true);
        }

        return $redirect;
    }
}
