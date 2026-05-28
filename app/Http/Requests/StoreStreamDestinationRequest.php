<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesOwnedBrand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStreamDestinationRequest extends FormRequest
{
    use AuthorizesOwnedBrand;

    public function authorize(): bool
    {
        return $this->ownsBrand();
    }

    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'integer', Rule::exists('brands', 'id')->where('user_id', $this->user()->id)],
            'name' => ['required', 'string', 'max:160'],
            'platform' => ['required', Rule::in(['youtube', 'facebook', 'twitch', 'linkedin', 'twitter', 'custom'])],
            'rtmp_url' => ['required', 'url', 'max:255'],
            'stream_key' => ['required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
