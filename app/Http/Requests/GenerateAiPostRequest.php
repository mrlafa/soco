<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesOwnedBrand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateAiPostRequest extends FormRequest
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
            'platform' => ['required', 'string', 'max:60'],
            'content_type' => ['required', 'string', 'max:80'],
            'goal' => ['required', 'string', 'max:500'],
            'topic' => ['required', 'string', 'max:200'],
        ];
    }
}
