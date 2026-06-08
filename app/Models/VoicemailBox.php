<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoicemailBox extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'extension_id', 'name', 'notification_email', 'notification_phone'];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(TelephonyWorkspace::class, 'workspace_id');
    }
}
