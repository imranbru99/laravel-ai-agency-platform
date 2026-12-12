<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Lead extends Model
{
    use LogsActivity;

    public const STAGES = [
        'new' => 'New',
        'qualified' => 'Qualified',
        'proposal_sent' => 'Proposal Sent',
        'negotiation' => 'Negotiation',
        'won' => 'Won',
        'lost' => 'Lost',
    ];

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'service_id', 'source', 'stage',
        'estimated_value', 'notes', 'ai_score', 'ai_score_rationale',
        'assigned_to', 'next_follow_up_at', 'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'estimated_value' => 'decimal:2',
            'next_follow_up_at' => 'datetime',
            'is_sample' => 'boolean',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class)->latest();
    }

    public function emailDrafts(): HasMany
    {
        return $this->hasMany(LeadEmailDraft::class)->latest();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['stage', 'assigned_to', 'estimated_value', 'ai_score'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
