<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseStudy extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug', 'title', 'client_label', 'industry_id', 'service_id', 'summary',
        'challenge', 'solution', 'architecture', 'outcomes', 'tech_stack',
        'cover_image', 'is_featured', 'is_published', 'is_sample', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'summary' => 'array',
            'challenge' => 'array',
            'solution' => 'array',
            'architecture' => 'array',
            'outcomes' => 'array',
            'tech_stack' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'is_sample' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->latest('published_at');
    }
}
