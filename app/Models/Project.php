<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'code', 'client_user_id', 'manager_user_id', 'contract_id', 'title',
        'description', 'status', 'progress_percent', 'budget_amount',
        'currency', 'starts_at', 'due_at', 'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'budget_amount' => 'decimal:2',
            'starts_at' => 'date',
            'due_at' => 'date',
            'is_sample' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_user_id');
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(ProjectMilestone::class)->orderBy('sort_order');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class);
    }

    public function timeEntries(): HasMany
    {
        return $this->hasMany(TimeEntry::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(ProjectFile::class)->latest();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ProjectMessage::class)->oldest();
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
