<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasTranslations;

    protected $fillable = ['title', 'subtitle', 'cta_label', 'cta_url', 'image_path', 'sort_order', 'is_active', 'is_sample'];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'subtitle' => 'array',
            'cta_label' => 'array',
            'is_active' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }
}
