<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'xp', 'level', 'primary_class', 'has_completed_quiz'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'xp' => 'integer',
            'level' => 'integer',
            'has_completed_quiz' => 'boolean',
        ];
    }

    /**
     * Quest submissions owned by this user.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Peer reviews submitted by this user as a reviewer.
     */
    public function peerReviews(): HasMany
    {
        return $this->hasMany(PeerReview::class, 'reviewer_id');
    }

    /**
     * Daily 5-second check-in logs owned by this user.
     */
    public function dailyCheckins(): HasMany
    {
        return $this->hasMany(DailyCheckin::class);
    }

    /**
     * Label fokus kebiasaan non-RPG untuk ditampilkan di UI Warm Daylight.
     */
    public function focusLabel(): string
    {
        return match ($this->primary_class) {
            'The Strategist' => 'Pengelola Keuangan',
            'The Vitality' => 'Penjaga Pola Tidur & Energi',
            'The Guardian' => 'Penggerak Aksi Hijau',
            default => 'Penumbuh Kebiasaan',
        };
    }

    /**
     * Calculate current level XP progress bounds and percentage.
     *
     * @return array{current_xp: int, level: int, floor_xp: int, next_level_xp: int, xp_into_level: int, xp_needed: int, percentage: int}
     */
    public function xpProgress(): array
    {
        $xp = max(0, (int) $this->xp);
        $level = max(1, (int) $this->level);
        $floorXp = (int) (pow($level - 1, 2) * 100);
        $nextLevelXp = (int) (pow($level, 2) * 100);
        $xpNeeded = max(1, $nextLevelXp - $floorXp);
        $xpIntoLevel = max(0, $xp - $floorXp);
        $percentage = (int) min(100, max(0, round(($xpIntoLevel / $xpNeeded) * 100)));

        return [
            'current_xp' => $xp,
            'level' => $level,
            'floor_xp' => $floorXp,
            'next_level_xp' => $nextLevelXp,
            'xp_into_level' => $xpIntoLevel,
            'xp_needed' => $xpNeeded,
            'percentage' => $percentage,
        ];
    }
}
