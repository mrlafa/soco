<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostAnalytics extends Model
{
    use HasFactory;

    protected $table = 'post_analytics';

    protected $fillable = [
        'social_post_id',
        'reach',
        'likes',
        'comments',
        'shares',
        'clicks',
        'leads_generated',
        'engagement_rate',
    ];

    public function socialPost(): BelongsTo
    {
        return $this->belongsTo(SocialPost::class);
    }
}
