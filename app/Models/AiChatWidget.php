<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiChatWidget extends Model
{
    use HasFactory;

    protected $fillable = ['business_id', 'brand_color', 'greeting', 'lead_capture_enabled', 'embed_key'];

    protected function casts(): array
    {
        return ['lead_capture_enabled' => 'boolean'];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(AiReceptionistBusiness::class, 'business_id');
    }
}
