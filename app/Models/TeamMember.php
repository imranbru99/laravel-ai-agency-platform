<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name', 'role', 'bio', 'specialties', 'avatar_path',
        'linkedin_url', 'github_url', 'sort_order', 'is_published', 'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'role' => 'array',
            'bio' => 'array',
            'specialties' => 'array',
            'is_published' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }
}
