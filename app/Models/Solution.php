<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Solution extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug', 'name', 'tagline', 'description', 'features', 'deployment_options',
        'demo_url', 'is_published', 'is_sample', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'tagline' => 'array',
            'description' => 'array',
            'features' => 'array',
            'deployment_options' => 'array',
            'is_published' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }
}
