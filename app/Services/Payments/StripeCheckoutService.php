<?php

namespace App\Services\Payments;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Support\Facades\Http;

class StripeCheckoutService
{
    /**
     * @return array<string, mixed>
     */
    public function createCheckoutSession(Donation $donation, Campaign $campaign, string $currencyCode, string $successUrl, string $cancelUrl): array
    {
        $secretKey = business_config('stripe_secret_key');

        if (! $secretKey) {
            throw new \RuntimeException('Stripe secret key is not configured.');
        }

        $amount = (int) round(((float) $donation->amount) * 100);
        $currency = strtolower($currencyCode);

        $payload = [
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'client_reference_id' => (string) $donation->id,
            'payment_method_types[0]' => 'card',
            'line_items[0][quantity]' => 1,
            'line_items[0][price_data][currency]' => $currency,
            'line_items[0][price_data][unit_amount]' => $amount,
            'line_items[0][price_data][product_data][name]' => "Donation - {$campaign->title}",
            'metadata[donation_id]' => (string) $donation->id,
            'metadata[campaign_id]' => (string) $campaign->id,
        ];

        $response = Http::asForm()
            ->withToken($secretKey)
            ->post('https://api.stripe.com/v1/checkout/sessions', $payload);

        if (! $response->successful()) {
            $error = $response->json('error.message') ?? 'Unable to create Stripe Checkout session.';
            throw new \RuntimeException($error);
        }

        return $response->json();
    }

    /**
     * @return array<string, mixed>
     */
    public function retrieveCheckoutSession(string $sessionId): array
    {
        $secretKey = business_config('stripe_secret_key');

        if (! $secretKey) {
            throw new \RuntimeException('Stripe secret key is not configured.');
        }

        $response = Http::withToken($secretKey)
            ->get("https://api.stripe.com/v1/checkout/sessions/{$sessionId}");

        if (! $response->successful()) {
            throw new \RuntimeException('Unable to retrieve Stripe session.');
        }

        return $response->json();
    }
}
