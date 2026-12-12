<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    use HasTranslations;

    protected $fillable = ['page_id', 'type', 'heading', 'subheading', 'body', 'settings', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'heading' => 'array',
            'subheading' => 'array',
            'body' => 'array',
            'settings' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
