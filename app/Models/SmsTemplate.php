<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class SmsTemplate extends Model
{
    use HasTranslations;

    protected $fillable = ['key', 'name', 'body', 'is_active'];

    protected function casts(): array
    {
        return [
            'body' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
