<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogPost extends Model
{
    use HasTranslations;

    protected $fillable = [
        'blog_category_id', 'author_id', 'slug', 'title', 'excerpt', 'content',
        'cover_image', 'tags', 'read_time_minutes', 'is_published', 'is_sample',
        'published_at', 'seo_title', 'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'excerpt' => 'array',
            'content' => 'array',
            'tags' => 'array',
            'seo_title' => 'array',
            'seo_description' => 'array',
            'is_published' => 'boolean',
            'is_sample' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->latest('published_at');
    }
}
