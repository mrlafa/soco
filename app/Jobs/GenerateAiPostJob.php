<?php

namespace App\Jobs;

use App\Models\Brand;
use App\Models\SocialPost;
use App\Services\OpenAIContentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateAiPostJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $brandId,
        public int $userId,
        public array $input,
    ) {
    }

    public function handle(OpenAIContentService $service): void
    {
        $brand = Brand::query()
            ->whereKey($this->brandId)
            ->where('user_id', $this->userId)
            ->firstOrFail();

        $payload = $service->generate($brand, $this->input, $this->userId);

        SocialPost::create($payload + [
            'brand_id' => $brand->id,
            'platform' => $this->input['platform'],
            'content_type' => $this->input['content_type'],
            'topic' => $this->input['topic'],
            'status' => 'draft',
            'approval_status' => 'pending',
        ]);
    }
}
