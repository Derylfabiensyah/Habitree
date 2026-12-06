<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'node_id',
        'proof_text',
        'proof_image_path',
        'status',
        'shared_to_circle',
    ];

    /**
     * Attribute type casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'shared_to_circle' => 'boolean',
        ];
    }

    /**
     * User who submitted this quest proof.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Target skill tree node for this submission.
     */
    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class);
    }

    /**
     * Community peer reviews evaluated on this submission.
     */
    public function peerReviews(): HasMany
    {
        return $this->hasMany(PeerReview::class);
    }
}
