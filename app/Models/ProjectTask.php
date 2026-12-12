<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectTask extends Model
{
    protected $fillable = ['project_id', 'milestone_id', 'assigned_to', 'title', 'description', 'status', 'priority', 'estimated_hours', 'due_at'];

    protected function casts(): array
    {
        return [
            'estimated_hours' => 'decimal:2',
            'due_at' => 'date',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
