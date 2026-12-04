<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    use HasFactory;

    public const STACK_CATEGORIES = [
        'backend' => 'BACKEND & FRAMEWORKS',
        'frontend' => 'FRONTEND',
        'database' => 'DATABASES',
        'devops' => 'DEVOPS & TOOLING',
    ];

    public const CAPABILITY_CATEGORY = 'capability';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'icon',
        'proficiency',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'proficiency' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_skills')->withTimestamps();
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeTechnologies(Builder $query): Builder
    {
        return $query->whereIn('category', array_keys(self::STACK_CATEGORIES));
    }

    public function scopeCapabilities(Builder $query): Builder
    {
        return $query->where('category', self::CAPABILITY_CATEGORY);
    }
}
