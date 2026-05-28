<?php

namespace App\Http\Requests;

class UpdateStreamDestinationRequest extends StoreStreamDestinationRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('stream_destination')) ?? false;
    }
}
