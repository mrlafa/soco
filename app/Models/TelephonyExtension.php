<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelephonyExtension extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'extension_number', 'name', 'forward_to', 'voicemail_enabled', 'three_way_calling_enabled', 'is_active'];

    protected function casts(): array
    {
        return [
            'voicemail_enabled' => 'boolean',
            'three_way_calling_enabled' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(TelephonyWorkspace::class, 'workspace_id');
    }
}
