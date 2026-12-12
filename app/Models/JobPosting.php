<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug', 'title', 'department', 'location', 'employment_type', 'salary_range',
        'description', 'requirements', 'is_published', 'is_sample', 'closes_at',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'description' => 'array',
            'requirements' => 'array',
            'is_published' => 'boolean',
            'is_sample' => 'boolean',
            'closes_at' => 'date',
        ];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
