<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class SocialPost extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'brand_id',
        'campaign_id',
        'platform',
        'content_type',
        'topic',
        'hook',
        'caption',
        'cta',
        'hashtags',
        'image_prompt',
        'video_prompt',
        'target_audience',
        'lead_magnet',
        'status',
        'approval_status',
        'scheduled_at',
        'published_at',
        'published_url',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function analytics(): HasOne
    {
        return $this->hasOne(PostAnalytics::class);
    }
}
