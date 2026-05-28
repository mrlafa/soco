<?php

namespace App\Http\Requests;

class UpdateSocialPostRequest extends StoreSocialPostRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('social_post')) ?? false;
    }
}
