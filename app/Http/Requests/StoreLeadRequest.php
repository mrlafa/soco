<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesOwnedBrand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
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
            'email' => ['nullable', 'email:rfc,dns', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'business_name' => ['nullable', 'string', 'max:160'],
            'source_platform' => ['nullable', 'string', 'max:80'],
            'service_interest' => ['nullable', 'string', 'max:160'],
            'budget' => ['nullable', 'string', 'max:80'],
            'timeline' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['new', 'contacted', 'interested', 'proposal_sent', 'won', 'lost'])],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
