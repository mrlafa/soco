<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyTwilioSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('services.twilio.webhook_secret') ?: config('services.twilio.token');

        if (! $secret || app()->environment('local')) {
            return $next($request);
        }

        $signature = (string) $request->header('X-Twilio-Signature');
        $url = $request->fullUrl();
        $data = $request->post();
        ksort($data);

        $payload = $url.implode('', array_map(fn ($key, $value): string => $key.$value, array_keys($data), $data));
        $expected = base64_encode(hash_hmac('sha1', $payload, $secret, true));

        abort_unless(hash_equals($expected, $signature), 403, 'Invalid Twilio signature.');

        return $next($request);
    }
}
