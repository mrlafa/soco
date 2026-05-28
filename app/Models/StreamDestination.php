<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StreamDestination extends Model
{
    use HasFactory;

    protected $fillable = ['brand_id', 'name', 'platform', 'rtmp_url', 'stream_key', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'rtmp_url' => 'encrypted',
            'stream_key' => 'encrypted',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function liveStreams(): BelongsToMany
    {
        return $this->belongsToMany(LiveStream::class, 'live_stream_destinations')
            ->withPivot(['status', 'error_message'])
            ->withTimestamps();
    }
}
