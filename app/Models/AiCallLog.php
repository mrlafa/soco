<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AiCallLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'twilio_call_sid',
        'from_number',
        'to_number',
        'caller_name',
        'caller_email',
        'duration_seconds',
        'status',
        'intent',
        'lead_score',
        'summary',
        'transcript',
        'recording_url',
        'language',
        'sentiment',
        'action_items',
        'suggested_follow_up',
        'notification_sent',
    ];

    protected function casts(): array
    {
        return [
            'action_items' => 'array',
            'notification_sent' => 'boolean',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(AiReceptionistBusiness::class, 'business_id');
    }

    public function appointment(): HasOne
    {
        return $this->hasOne(AiAppointment::class, 'call_log_id');
    }
}
