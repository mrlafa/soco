<?php

namespace App\Services;

use App\Exceptions\OpenAIContentException;
use App\Models\Brand;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use JsonException;

class OpenAIContentService
{
    /**
     * @return array{hook:string,caption:string,cta:string,hashtags:string,image_prompt:string,video_prompt:string,target_audience:string,lead_magnet:string}
     */
    public function generate(Brand $brand, array $input, int $userId): array
    {
        $context = [
            'user_id' => $userId,
            'brand_id' => $brand->id,
            'platform' => $this->clean($input['platform'] ?? ''),
            'timestamp' => now()->toIso8601String(),
        ];

        try {
            $apiKey = config('services.openai.api_key');

            if (! is_string($apiKey) || trim($apiKey) === '') {
                throw new OpenAIContentException('OpenAI API key is missing.');
            }

            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->asJson()
                ->retry(2, 500)
                ->timeout(30)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o',
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        ['role' => 'system', 'content' => 'Return valid JSON only.'],
                        ['role' => 'user', 'content' => $this->prompt($brand, $input)],
                    ],
                ]);

            if ($response->failed()) {
                throw new OpenAIContentException('OpenAI request failed with status '.$response->status().'.');
            }

            $content = data_get($response->json(), 'choices.0.message.content');

            if (! is_string($content) || trim($content) === '') {
                throw new OpenAIContentException('OpenAI returned an empty response.');
            }

            $decoded = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
            $validated = $this->validatePayload($decoded);

            Log::channel('daily')->info('AI generation attempt', $context + ['success' => true]);

            return $validated;
        } catch (JsonException $exception) {
            Log::channel('daily')->warning('AI generation attempt', $context + ['success' => false, 'error' => 'json_decode']);

            throw new OpenAIContentException('OpenAI returned invalid JSON.', previous: $exception);
        } catch (\Throwable $exception) {
            Log::channel('daily')->warning('AI generation attempt', $context + ['success' => false, 'error' => $exception->getMessage()]);

            if ($exception instanceof OpenAIContentException) {
                throw $exception;
            }

            throw new OpenAIContentException('Unable to generate AI content.', previous: $exception);
        }
    }

    protected function prompt(Brand $brand, array $input): string
    {
        return strtr(
            <<<'PROMPT'
You are Nuvek AI Social Media Manager.

Create a complete social media post package for the following brand.

Brand Name: {brand_name}
Industry: {industry}
Services: {services}
Target Audience: {target_audience}
Tone: {brand_tone}
Platform: {platform}
Content Type: {content_type}
Goal: {goal}
Topic: {topic}

Generate:
1. Hook
2. Caption
3. CTA
4. Hashtags
5. Image prompt
6. Video/Reel prompt
7. Target audience
8. Lead magnet idea

Keep the tone professional, simple, futuristic, trustworthy, and conversion-focused.
Return valid JSON only. No explanation, no markdown, no backticks.
PROMPT,
            [
                '{brand_name}' => $this->clean($brand->name),
                '{industry}' => $this->clean($brand->industry),
                '{services}' => $this->clean($brand->services ?? ''),
                '{target_audience}' => $this->clean($brand->target_audience ?? ''),
                '{brand_tone}' => $this->clean($brand->brand_tone ?? 'professional'),
                '{platform}' => $this->clean($input['platform'] ?? ''),
                '{content_type}' => $this->clean($input['content_type'] ?? ''),
                '{goal}' => $this->clean($input['goal'] ?? ''),
                '{topic}' => $this->clean($input['topic'] ?? ''),
            ],
        );
    }

    protected function clean(mixed $value): string
    {
        return trim(strip_tags((string) $value));
    }

    /**
     * @return array{hook:string,caption:string,cta:string,hashtags:string,image_prompt:string,video_prompt:string,target_audience:string,lead_magnet:string}
     */
    protected function validatePayload(mixed $payload): array
    {
        if (! is_array($payload)) {
            throw new OpenAIContentException('OpenAI response JSON was not an object.');
        }

        $required = ['hook', 'caption', 'cta', 'hashtags', 'image_prompt', 'video_prompt', 'target_audience', 'lead_magnet'];
        $missing = array_filter($required, fn (string $key): bool => ! Arr::has($payload, $key) || ! is_scalar($payload[$key]));

        if ($missing !== []) {
            throw new OpenAIContentException('OpenAI response is missing required fields: '.implode(', ', $missing));
        }

        return collect($required)
            ->mapWithKeys(fn (string $key): array => [$key => $this->clean($payload[$key])])
            ->all();
    }
}
