<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeerReview extends Model
{
    use HasFactory;

    public const DECISION_APPROVE = 'approve';

    public const DECISION_REJECT = 'reject';

    protected $fillable = [
        'submission_id',
        'reviewer_id',
        'decision',
        'feedback',
    ];

    /**
     * Submission being reviewed.
     */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * Community member who performed the review.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
