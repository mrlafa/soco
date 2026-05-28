<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesOwnedBrand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLiveStreamRequest extends FormRequest
{
    use AuthorizesOwnedBrand;

    public function authorize(): bool
    {
        return $this->ownsBrand();
    }

    public function rules(): array
    {
        $brandIds = $this->user()->brands()->select('id');

        return [
            'brand_id' => ['required', 'integer', Rule::exists('brands', 'id')->where('user_id', $this->user()->id)],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:3000'],
            'scheduled_at' => ['nullable', 'date', 'after:now'],
            'destination_ids' => ['required', 'array', 'min:1'],
            'destination_ids.*' => ['integer', Rule::exists('stream_destinations', 'id')->where(fn ($query) => $query->whereIn('brand_id', $brandIds))],
        ];
    }
}
