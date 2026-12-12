<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupportTicket extends Model
{
    protected $fillable = [
        'ticket_number', 'client_user_id', 'project_id', 'assigned_to', 'subject',
        'category', 'priority', 'status', 'sla_due_at', 'first_responded_at',
        'resolved_at', 'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'sla_due_at' => 'datetime',
            'first_responded_at' => 'datetime',
            'resolved_at' => 'datetime',
            'is_sample' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(TicketReply::class)->oldest();
    }

    public function isSlaBreached(): bool
    {
        if (in_array($this->status, ['resolved', 'closed'], true) || ! $this->sla_due_at) {
            return false;
        }

        return now()->isAfter($this->sla_due_at);
    }

    public static function slaHoursForPriority(string $priority): int
    {
        return match ($priority) {
            'urgent' => 4,
            'high' => 8,
            'low' => 48,
            default => 24,
        };
    }
}
