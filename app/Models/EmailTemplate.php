<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    use HasTranslations;

    protected $fillable = ['key', 'name', 'subject', 'body_html', 'variables', 'is_active'];

    protected function casts(): array
    {
        return [
            'subject' => 'array',
            'body_html' => 'array',
            'variables' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
