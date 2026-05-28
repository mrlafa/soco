<?php

namespace App\Http\Requests\Concerns;

use App\Models\Brand;

trait AuthorizesOwnedBrand
{
    protected function ownsBrand(?int $brandId = null): bool
    {
        $brandId ??= (int) $this->input('brand_id');

        return Brand::query()
            ->whereKey($brandId)
            ->where('user_id', $this->user()?->id)
            ->exists();
    }
}
