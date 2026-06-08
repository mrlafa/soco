<?php

namespace App\Services\AiReceptionist;

use App\Models\AiCallLog;
use Illuminate\Support\Facades\Http;

class CallAnalysisService
{
    public function summarize(AiCallLog $callLog): array
    {
        $apiKey = config('services.openai.api_key');

        if (! $apiKey || ! $callLog->transcript) {
            return [
                'summary' => $callLog->summary ?? 'Call transcript is pending.',
                'intent' => 'unknown',
                'lead_score' => 30,
                'sentiment' => 'neutral',
                'action_items' => ['Review call manually.'],
                'suggested_follow_up' => 'Thanks for calling. Our team will follow up shortly.',
            ];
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
                    ['role' => 'system', 'content' => 'Return JSON with summary, intent, lead_score, sentiment, action_items, suggested_follow_up.'],
                    ['role' => 'user', 'content' => "Analyze this receptionist call transcript:\n\n".$callLog->transcript],
                ],
            ])
            ->throw()
            ->json('choices.0.message.content');

        $payload = json_decode((string) $response, true);

        return [
            'summary' => strip_tags((string) ($payload['summary'] ?? 'Call completed.')),
            'intent' => in_array($payload['intent'] ?? 'unknown', ['sales', 'support', 'appointment', 'pricing', 'hours_location', 'urgent', 'spam', 'unknown'], true) ? $payload['intent'] : 'unknown',
            'lead_score' => min(100, max(0, (int) ($payload['lead_score'] ?? 40))),
            'sentiment' => strip_tags((string) ($payload['sentiment'] ?? 'neutral')),
            'action_items' => array_values(array_filter((array) ($payload['action_items'] ?? []), 'is_string')),
            'suggested_follow_up' => strip_tags((string) ($payload['suggested_follow_up'] ?? 'Follow up with the caller.')),
        ];
    }
}
