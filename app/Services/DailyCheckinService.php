<?php

namespace App\Services;

use App\Models\DailyCheckin;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DailyCheckinService
{
    public const POINTS_PER_HABIT = 10;

    public function __construct(
        private readonly GamificationService $gamification
    ) {}

    /**
     * Simpan atau perbarui check-in 5 detik hari ini dan berikan selisih poin tumbuh.
     *
     * @return array{checkin: DailyCheckin, points_added: int, leveled_up: bool, completed_count: int}
     */
    public function recordToday(
        User $user,
        bool $sleepOk,
        bool $financeOk,
        bool $greenOk,
        ?string $note = null
    ): array {
        return DB::transaction(function () use ($user, $sleepOk, $financeOk, $greenOk, $note) {
            $today = Carbon::today()->toDateString();

            $checkin = DailyCheckin::query()
                ->where('user_id', $user->id)
                ->whereDate('checked_in_date', $today)
                ->lockForUpdate()
                ->first();

            if ($checkin === null) {
                $checkin = new DailyCheckin([
                    'user_id' => $user->id,
                    'checked_in_date' => $today,
                    'points_awarded' => 0,
                ]);
            }

            $completedCount = (int) $sleepOk + (int) $financeOk + (int) $greenOk;
            $targetPoints = $completedCount * self::POINTS_PER_HABIT;
            $previousPoints = (int) $checkin->points_awarded;

            // Hanya tambahkan selisih positif agar pembaruan check-in di hari yang sama tidak menggandakan poin
            $pointsAdded = max(0, $targetPoints - $previousPoints);

            $checkin->sleep_ok = $sleepOk;
            $checkin->finance_ok = $financeOk;
            $checkin->green_ok = $greenOk;
            $checkin->note = $note !== null && trim($note) !== '' ? trim($note) : null;
            $checkin->points_awarded = max($previousPoints, $targetPoints);
            $checkin->save();

            $leveledUp = false;
            if ($pointsAdded > 0) {
                $reward = $this->gamification->awardXp($user, $pointsAdded);
                $leveledUp = $reward['leveled_up'];
            }

            return [
                'checkin' => $checkin,
                'points_added' => $pointsAdded,
                'leveled_up' => $leveledUp,
                'completed_count' => $completedCount,
            ];
        });
    }

    /**
     * Ambil ringkasan check-in hari ini, status ekspresi maskot, streak, dan riwayat 7 hari terakhir.
     *
     * @return array{
     *     today_checkin: ?DailyCheckin,
     *     has_checked_in_today: bool,
     *     mascot_state: string,
     *     mascot_image: string,
     *     streak_days: int,
     *     last_7_days: array<int, array{date: string, label: string, completed_count: int, is_today: bool}>
     * }
     */
    public function getSummaryForUser(User $user): array
    {
        $today = Carbon::today();
        $windowStart = $today->copy()->subDays(60);

        $checkins = DailyCheckin::query()
            ->where('user_id', $user->id)
            ->whereDate('checked_in_date', '>=', $windowStart->toDateString())
            ->orderByDesc('checked_in_date')
            ->get();

        $byDate = $checkins->keyBy(fn (DailyCheckin $item) => $item->checked_in_date->toDateString());
        $todayKey = $today->toDateString();
        $todayCheckin = $byDate->get($todayKey);

        $hasCheckedInToday = $todayCheckin !== null && $todayCheckin->completedHabitsCount() >= 1;
        $mascotState = $hasCheckedInToday ? 'happy' : 'waiting';
        $mascotImage = $hasCheckedInToday
            ? '/images/mascot/habitree-happy.jpg'
            : '/images/mascot/habitree-waiting.jpg';

        // Hitung streak beruntun mulai dari hari ini (atau kemarin jika hari ini belum check-in)
        $streakDays = 0;
        $cursor = $hasCheckedInToday ? $today->copy() : $today->copy()->subDay();
        while (true) {
            $entry = $byDate->get($cursor->toDateString());
            if ($entry === null || $entry->completedHabitsCount() < 1) {
                break;
            }
            $streakDays++;
            $cursor->subDay();
        }

        $dayLabels = [
            0 => 'Min',
            1 => 'Sen',
            2 => 'Sel',
            3 => 'Rab',
            4 => 'Kam',
            5 => 'Jum',
            6 => 'Sab',
        ];

        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $dateKey = $date->toDateString();
            $entry = $byDate->get($dateKey);

            $last7Days[] = [
                'date' => $dateKey,
                'label' => $dayLabels[$date->dayOfWeek] ?? $date->format('D'),
                'completed_count' => $entry ? $entry->completedHabitsCount() : 0,
                'is_today' => $dateKey === $todayKey,
            ];
        }

        return [
            'today_checkin' => $todayCheckin,
            'has_checked_in_today' => $hasCheckedInToday,
            'mascot_state' => $mascotState,
            'mascot_image' => $mascotImage,
            'streak_days' => $streakDays,
            'last_7_days' => $last7Days,
        ];
    }
}
