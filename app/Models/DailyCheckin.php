<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyCheckin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'checked_in_date',
        'sleep_ok',
        'finance_ok',
        'green_ok',
        'note',
        'points_awarded',
    ];

    /**
     * Casts for daily check-in attributes.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'checked_in_date' => 'date',
            'sleep_ok' => 'boolean',
            'finance_ok' => 'boolean',
            'green_ok' => 'boolean',
            'points_awarded' => 'integer',
        ];
    }

    /**
     * Owner of this daily check-in record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hitung berapa kebiasaan (0–3) yang berhasil dicentang pada hari ini.
     */
    public function completedHabitsCount(): int
    {
        return (int) $this->sleep_ok + (int) $this->finance_ok + (int) $this->green_ok;
    }
}
