<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TelephonyCallNote extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'call_log_id', 'contact_id', 'user_id', 'note'];

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(TelephonyCallTag::class, 'telephony_call_note_tag', 'call_note_id', 'call_tag_id');
    }
}
