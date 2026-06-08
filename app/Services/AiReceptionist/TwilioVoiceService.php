<?php

namespace App\Services\AiReceptionist;

use App\Models\AiCallLog;
use App\Models\AiReceptionistBusiness;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwilioVoiceService
{
    public function twimlForIncomingCall(AiReceptionistBusiness $business, AiCallLog $callLog): string
    {
        $greeting = htmlspecialchars($business->receptionist?->greeting_message ?: 'Thanks for calling. How can I help today?', ENT_XML1);
        $record = $business->receptionist?->call_recording_enabled ? ' record="record-from-answer-dual"' : '';

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Response>
    <Say voice="Polly.Joanna">{$greeting}</Say>
    <Gather input="speech" timeout="4" speechTimeout="auto" action="/api/twilio/transcript" method="POST"{$record}>
        <Say voice="Polly.Joanna">Please tell me how I can help.</Say>
    </Gather>
    <Say voice="Polly.Joanna">I did not catch that. I will let the team know you called.</Say>
    <Hangup/>
</Response>
XML;
    }

    public function sendSms(string $to, string $message): void
    {
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from = config('services.twilio.phone_number');

        if (! $sid || ! $token || ! $from) {
            Log::channel('daily')->warning('Twilio SMS skipped; credentials missing.', ['to' => $to]);
            return;
        }

        Http::withBasicAuth($sid, $token)
            ->asForm()
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'From' => $from,
                'To' => $to,
                'Body' => $message,
            ])
            ->throw();
    }
}
