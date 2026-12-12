<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasTranslations;

    protected $fillable = [
        'service_category_id', 'slug', 'name', 'short_description', 'problem', 'solution',
        'deliverables', 'process_steps', 'tech_stack', 'timeline', 'starting_price',
        'price_note', 'faqs', 'is_featured', 'is_published', 'is_sample', 'sort_order',
        'seo_title', 'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'short_description' => 'array',
            'problem' => 'array',
            'solution' => 'array',
            'deliverables' => 'array',
            'process_steps' => 'array',
            'tech_stack' => 'array',
            'timeline' => 'array',
            'price_note' => 'array',
            'faqs' => 'array',
            'seo_title' => 'array',
            'seo_description' => 'array',
            'starting_price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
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
