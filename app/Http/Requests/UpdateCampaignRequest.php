<?php

namespace App\Http\Requests;

class UpdateCampaignRequest extends StoreCampaignRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('campaign')) ?? false;
    }
}
