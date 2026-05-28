<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesOwnedBrand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCampaignRequest extends FormRequest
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
            'goal' => ['nullable', 'string', 'max:3000'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['draft', 'active', 'completed', 'paused'])],
        ];
    }
}
