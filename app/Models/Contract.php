<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    protected $fillable = [
        'contract_number', 'proposal_id', 'client_user_id', 'title', 'body_html',
        'value_amount', 'currency', 'status', 'signed_by_name', 'signed_at', 'signed_ip',
    ];

    protected function casts(): array
    {
        return [
            'value_amount' => 'decimal:2',
            'signed_at' => 'datetime',
        ];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }
}
