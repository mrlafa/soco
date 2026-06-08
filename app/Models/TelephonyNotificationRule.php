<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelephonyNotificationRule extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'name', 'event', 'channel', 'destination', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
