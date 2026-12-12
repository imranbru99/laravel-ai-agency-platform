<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsletterCampaign extends Model
{
    use HasTranslations;

    protected $fillable = ['subject', 'body_html', 'status', 'sent_count', 'scheduled_at', 'sent_at', 'created_by'];

    protected function casts(): array
    {
        return [
            'subject' => 'array',
            'body_html' => 'array',
            'scheduled_at' => 'datetime',
            'sent_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
