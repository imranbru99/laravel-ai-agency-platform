<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiUsageLog extends Model
{
    protected $fillable = [
        'provider', 'model', 'feature', 'prompt_tokens', 'completion_tokens',
        'estimated_cost_usd', 'status', 'error_message', 'ip_address', 'user_id',
    ];

    protected function casts(): array
    {
        return ['estimated_cost_usd' => 'decimal:6'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
