<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AiReceptionistBusiness extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'industry',
        'website',
        'email',
        'phone_number',
        'timezone',
        'twilio_phone_number',
        'twilio_phone_sid',
        'onboarding_completed',
    ];

    protected function casts(): array
    {
        return ['onboarding_completed' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function receptionist(): HasOne
    {
        return $this->hasOne(AiReceptionist::class, 'business_id');
    }

    public function knowledgeItems(): HasMany
    {
        return $this->hasMany(AiReceptionistKnowledgeItem::class, 'business_id');
    }

    public function callLogs(): HasMany
    {
        return $this->hasMany(AiCallLog::class, 'business_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(AiAppointment::class, 'business_id');
    }

    public function chatWidget(): HasOne
    {
        return $this->hasOne(AiChatWidget::class, 'business_id');
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(AiBusinessSubscription::class, 'business_id');
    }
}
