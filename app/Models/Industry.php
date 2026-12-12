<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Industry extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug', 'name', 'summary', 'challenges', 'ai_use_cases', 'expected_outcomes',
        'icon', 'sort_order', 'is_published', 'seo_title', 'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'summary' => 'array',
            'challenges' => 'array',
            'ai_use_cases' => 'array',
            'expected_outcomes' => 'array',
            'seo_title' => 'array',
            'seo_description' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function caseStudies(): HasMany
    {
        return $this->hasMany(CaseStudy::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }
}
