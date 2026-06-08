<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiAdminAuditLog extends Model
{
    use HasFactory;

    protected $fillable = ['admin_user_id', 'action', 'auditable_type', 'auditable_id', 'metadata', 'ip_address'];

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }
}
