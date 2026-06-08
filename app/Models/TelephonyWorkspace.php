<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TelephonyWorkspace extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'business_phone', 'country', 'timezone', 'enabled_products'];

    protected function casts(): array
    {
        return ['enabled_products' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function numbers(): HasMany
    {
        return $this->hasMany(TelephonyNumber::class, 'workspace_id');
    }

    public function ivrMenus(): HasMany
    {
        return $this->hasMany(IvrMenu::class, 'workspace_id');
    }

    public function extensions(): HasMany
    {
        return $this->hasMany(TelephonyExtension::class, 'workspace_id');
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(TelephonyCampaign::class, 'workspace_id');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(TelephonyContact::class, 'workspace_id');
    }
}
