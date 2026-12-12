<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaItem extends Model
{
    use HasTranslations;

    protected $fillable = ['title', 'file_path', 'disk', 'mime_type', 'size_bytes', 'alt_text', 'uploaded_by'];

    protected function casts(): array
    {
        return ['alt_text' => 'array'];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
