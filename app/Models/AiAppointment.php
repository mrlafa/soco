<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiAppointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'call_log_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'service',
        'starts_at',
        'duration_minutes',
        'buffer_minutes',
        'status',
        'google_calendar_event_id',
    ];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(AiReceptionistBusiness::class, 'business_id');
    }

    public function callLog(): BelongsTo
    {
        return $this->belongsTo(AiCallLog::class, 'call_log_id');
    }
}
