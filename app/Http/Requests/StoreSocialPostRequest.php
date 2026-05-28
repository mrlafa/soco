<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesOwnedBrand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSocialPostRequest extends FormRequest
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
            'campaign_id' => ['nullable', 'integer', Rule::exists('campaigns', 'id')->where(fn ($query) => $query->whereIn('brand_id', $brandIds))],
            'platform' => ['required', 'string', 'max:60'],
            'content_type' => ['required', 'string', 'max:80'],
            'topic' => ['nullable', 'string', 'max:200'],
            'hook' => ['nullable', 'string', 'max:1000'],
            'caption' => ['nullable', 'string', 'max:10000'],
            'cta' => ['nullable', 'string', 'max:1000'],
            'hashtags' => ['nullable', 'string', 'max:1000'],
            'image_prompt' => ['nullable', 'string', 'max:5000'],
            'video_prompt' => ['nullable', 'string', 'max:5000'],
            'target_audience' => ['nullable', 'string', 'max:2000'],
            'lead_magnet' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['draft', 'review', 'approved', 'scheduled', 'published', 'failed'])],
            'approval_status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'scheduled_at' => ['nullable', 'date'],
            'published_at' => ['nullable', 'date'],
            'published_url' => ['nullable', 'url', 'max:255'],
        ];
    }
}
