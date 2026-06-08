<?php

namespace App\Services\AiReceptionist;

use App\Models\AiCallLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function sendCallSummary(AiCallLog $callLog): void
    {
        $recipients = $callLog->business->receptionist?->email_summary_recipients ?: [$callLog->business->email];
        $apiKey = config('services.resend.api_key');

        if ($apiKey) {
            Http::withToken($apiKey)
                ->acceptJson()
                ->asJson()
                ->post('https://api.resend.com/emails', [
                    'from' => 'AI Receptionist <calls@nuvek.ai>',
                    'to' => $recipients,
                    'subject' => 'New call summary from AI Receptionist',
                    'html' => view('emails.ai-call-summary', ['call' => $callLog])->render(),
                ])
                ->throw();
        } else {
            Log::channel('daily')->info('Email summary skipped; Resend key missing.', ['call_log_id' => $callLog->id]);
        }

        $smsNumber = $callLog->business->receptionist?->sms_notification_number;
        if ($smsNumber && $callLog->business->receptionist?->sms_notifications_enabled) {
            app(TwilioVoiceService::class)->sendSms($smsNumber, 'New AI Receptionist call: '.$callLog->summary);
        }

        $callLog->update(['notification_sent' => true]);
    }
}
