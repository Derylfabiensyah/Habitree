<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkillTree extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'class_name',
        'accent_color',
        'description',
    ];

    /**
     * Nodes belonging to this skill tree, ordered sequentially.
     */
    public function nodes(): HasMany
    {
        return $this->hasMany(Node::class)->orderBy('node_number');
    }

    /**
     * Use slug for route model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
