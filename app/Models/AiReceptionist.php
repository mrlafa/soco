<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiReceptionist extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'name',
        'voice',
        'language',
        'greeting_message',
        'tone_style',
        'call_script',
        'business_hours',
        'after_hours_behavior',
        'emergency_keywords',
        'take_messages',
        'transfer_enabled',
        'call_transfer_number',
        'sms_notifications_enabled',
        'sms_notification_number',
        'email_summary_recipients',
        'appointment_scheduling_enabled',
        'call_recording_enabled',
        'data_retention_days',
    ];

    protected function casts(): array
    {
        return [
            'business_hours' => 'array',
            'emergency_keywords' => 'array',
            'email_summary_recipients' => 'array',
            'take_messages' => 'boolean',
            'transfer_enabled' => 'boolean',
            'sms_notifications_enabled' => 'boolean',
            'appointment_scheduling_enabled' => 'boolean',
            'call_recording_enabled' => 'boolean',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(AiReceptionistBusiness::class, 'business_id');
    }
}
