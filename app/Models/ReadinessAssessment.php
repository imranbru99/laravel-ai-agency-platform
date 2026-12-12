<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadinessAssessment extends Model
{
    protected $fillable = [
        'lead_id', 'name', 'email', 'company', 'answers', 'category_scores',
        'total_score', 'maturity_level', 'recommendations', 'report_token',
    ];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'category_scores' => 'array',
            'recommendations' => 'array',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
