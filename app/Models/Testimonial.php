<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasTranslations;

    protected $fillable = [
        'client_name', 'client_role', 'company_name', 'quote', 'rating',
        'avatar_path', 'sort_order', 'is_published', 'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'quote' => 'array',
            'is_published' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }
}
