<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ConsultationSlot extends Model
{
    protected $fillable = ['slot_date', 'start_time', 'end_time', 'timezone', 'is_booked', 'is_active'];

    protected function casts(): array
    {
        return [
            'slot_date' => 'date',
            'is_booked' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function consultation(): HasOne
    {
        return $this->hasOne(Consultation::class);
    }
}
