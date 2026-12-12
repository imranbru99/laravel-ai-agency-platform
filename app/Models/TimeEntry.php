<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeEntry extends Model
{
    protected $fillable = ['project_id', 'task_id', 'user_id', 'description', 'minutes', 'billable', 'hourly_rate', 'logged_date'];

    protected function casts(): array
    {
        return [
            'billable' => 'boolean',
            'hourly_rate' => 'decimal:2',
            'logged_date' => 'date',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
