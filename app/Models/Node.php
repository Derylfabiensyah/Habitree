<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Node extends Model
{
    use HasFactory;

    protected $fillable = [
        'skill_tree_id',
        'node_number',
        'title',
        'description',
        'quest_prompt',
        'xp_reward',
    ];

    protected function casts(): array
    {
        return [
            'node_number' => 'integer',
            'xp_reward' => 'integer',
        ];
    }

    /**
     * Parent skill tree of this node.
     */
    public function skillTree(): BelongsTo
    {
        return $this->belongsTo(SkillTree::class);
    }

    /**
     * Prerequisite nodes that must be approved before unlocking this node.
     */
    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(
            Node::class,
            'node_prerequisites',
            'node_id',
            'required_node_id'
        )->orderBy('node_number');
    }

    /**
     * Downstream nodes that require this node as a prerequisite.
     */
    public function dependents(): BelongsToMany
    {
        return $this->belongsToMany(
            Node::class,
            'node_prerequisites',
            'required_node_id',
            'node_id'
        )->orderBy('node_number');
    }

    /**
     * Submissions created for this node.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}
