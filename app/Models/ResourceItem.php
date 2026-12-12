<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ResourceItem extends Model
{
    use HasTranslations;

    protected $table = 'resources';

    protected $fillable = [
        'slug', 'title', 'description', 'type', 'file_path', 'disk',
        'requires_email', 'download_count', 'is_published', 'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'description' => 'array',
            'requires_email' => 'boolean',
            'is_published' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
