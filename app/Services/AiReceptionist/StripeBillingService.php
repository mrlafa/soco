<?php

namespace App\Services\AiReceptionist;

use App\Models\AiReceptionistBusiness;
use App\Models\AiSubscriptionPlan;
use Illuminate\Support\Facades\Http;

class StripeBillingService
{
    public function checkoutUrl(AiReceptionistBusiness $business, AiSubscriptionPlan $plan): string
    {
        $secret = config('services.stripe.secret');

        if (! $secret || ! $plan->stripe_price_id) {
            return rtrim((string) config('app.url'), '/').'/billing?checkout=not-configured';
        }

        $response = Http::withToken($secret)
            ->asForm()
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'subscription',
                'customer_email' => $business->email,
                'line_items[0][price]' => $plan->stripe_price_id,
                'line_items[0][quantity]' => 1,
                'subscription_data[trial_period_days]' => 30,
                'success_url' => config('app.url').'/billing?success=1',
                'cancel_url' => config('app.url').'/billing?cancelled=1',
                'metadata[business_id]' => $business->id,
            ])
            ->throw()
            ->json();

        return $response['url'];
    }
}
