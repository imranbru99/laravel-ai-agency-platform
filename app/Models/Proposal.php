<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Proposal extends Model
{
    protected $fillable = [
        'proposal_number', 'quote_id', 'lead_id', 'client_user_id', 'title',
        'executive_summary', 'scope_items', 'deliverables', 'timeline_summary',
        'subtotal', 'tax_amount', 'total_amount', 'currency', 'valid_until',
        'status', 'accepted_at',
    ];

    protected function casts(): array
    {
        return [
            'scope_items' => 'array',
            'deliverables' => 'array',
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'valid_until' => 'date',
            'accepted_at' => 'datetime',
        ];
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }

    public function contract(): HasOne
    {
        return $this->hasOne(Contract::class);
    }
}
