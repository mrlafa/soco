<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyStripeSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('services.stripe.webhook_secret');

        if (! $secret || app()->environment('local')) {
            return $next($request);
        }

        $header = (string) $request->header('Stripe-Signature');
        preg_match('/t=(\d+),v1=([a-f0-9]+)/', $header, $matches);
        abort_unless(count($matches) === 3, 403, 'Invalid Stripe signature.');

        $signedPayload = $matches[1].'.'.$request->getContent();
        $expected = hash_hmac('sha256', $signedPayload, $secret);

        abort_unless(hash_equals($expected, $matches[2]), 403, 'Invalid Stripe signature.');

        return $next($request);
    }
}
