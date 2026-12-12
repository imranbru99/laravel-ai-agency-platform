<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug', 'name', 'subtitle', 'billing_cycle', 'price', 'features',
        'cta_label', 'is_highlighted', 'is_published', 'is_sample', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'subtitle' => 'array',
            'features' => 'array',
            'cta_label' => 'array',
            'price' => 'decimal:2',
            'is_highlighted' => 'boolean',
            'is_published' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }
}
