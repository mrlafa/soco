<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class LiveStream extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'title',
        'description',
        'status',
        'scheduled_at',
        'stream_started_at',
        'stream_ended_at',
        'viewer_count',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'stream_started_at' => 'datetime',
            'stream_ended_at' => 'datetime',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function streamDestinations(): BelongsToMany
    {
        return $this->belongsToMany(StreamDestination::class, 'live_stream_destinations')
            ->withPivot(['status', 'error_message'])
            ->withTimestamps();
    }

    public function ingestUrl(): string
    {
        return 'rtmp://live.nuvek.io/live/'.hash('sha256', (string) $this->getKey());
    }
}
