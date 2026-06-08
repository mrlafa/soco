<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelephonyNumber extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'phone_number', 'type', 'status', 'provider_sid', 'routing_config'];

    protected function casts(): array
    {
        return ['routing_config' => 'array'];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(TelephonyWorkspace::class, 'workspace_id');
    }
}
