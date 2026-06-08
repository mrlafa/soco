<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IvrMenu extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'name', 'welcome_prompt', 'after_hours_prompt', 'language', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(TelephonyWorkspace::class, 'workspace_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(IvrMenuOption::class)->orderBy('sort_order');
    }
}
