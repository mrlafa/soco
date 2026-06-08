<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelephonyContact extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'name', 'phone_number', 'email', 'company', 'custom_fields'];

    protected function casts(): array
    {
        return ['custom_fields' => 'array'];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(TelephonyWorkspace::class, 'workspace_id');
    }
}
