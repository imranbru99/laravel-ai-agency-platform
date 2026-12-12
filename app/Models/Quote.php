<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
{
    protected $fillable = [
        'reference_code', 'lead_id', 'user_id', 'name', 'email', 'phone',
        'company', 'service_ids', 'project_scope', 'budget_range', 'timeline',
        'attachment_path', 'status', 'estimated_amount',
    ];

    protected function casts(): array
    {
        return [
            'service_ids' => 'array',
            'estimated_amount' => 'decimal:2',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }
}
