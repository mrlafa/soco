<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TelephonyCampaign extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'name', 'type', 'status', 'message', 'audio_url', 'scheduled_at', 'max_concurrent_calls'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(TelephonyWorkspace::class, 'workspace_id');
    }

    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(TelephonyContact::class, 'telephony_campaign_contacts', 'campaign_id', 'contact_id')
            ->withPivot(['status', 'last_attempted_at'])
            ->withTimestamps();
    }
}
