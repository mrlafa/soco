<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiSubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price_cents',
        'stripe_price_id',
        'monthly_call_minutes',
        'receptionists',
        'sms_notifications',
        'website_chat',
        'appointment_scheduling',
        'outbound_calls',
        'team_members',
    ];

    protected function casts(): array
    {
        return [
            'website_chat' => 'boolean',
            'appointment_scheduling' => 'boolean',
            'outbound_calls' => 'boolean',
        ];
    }
}
