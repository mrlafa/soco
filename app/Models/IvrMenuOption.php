<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IvrMenuOption extends Model
{
    use HasFactory;

    protected $fillable = ['ivr_menu_id', 'digit', 'label', 'action', 'target', 'sort_order'];

    public function ivrMenu(): BelongsTo
    {
        return $this->belongsTo(IvrMenu::class);
    }
}
