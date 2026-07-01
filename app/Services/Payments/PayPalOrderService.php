<?php

namespace App\Services\Payments;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayPalOrderService
{
    /**
     * @return array<string, mixed>
     */
    public function createOrder(Donation $donation, Campaign $campaign, string $currencyCode, string $returnUrl, string $cancelUrl): array
    {
        $token = $this->getAccessToken();

        $payload = [
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'custom_id' => (string) $donation->id,
                    'description' => "Donation - {$campaign->title}",
                    'amount' => [
                        'currency_code' => strtoupper($currencyCode),
                        'value' => number_format((float) $donation->amount, 2, '.', ''),
                    ],
                ],
            ],
            'application_context' => [
                'return_url' => $returnUrl,
                'cancel_url' => $cancelUrl,
                'brand_name' => $campaign->title,
                'shipping_preference' => 'NO_SHIPPING',
                'user_action' => 'PAY_NOW',
            ],
        ];

        $response = Http::withToken($token)
            ->post($this->baseUrl().'/v2/checkout/orders', $payload);

        if (! $response->successful()) {
            $error = $response->json('message') ?? $response->json('error_description') ?? 'Unable to create PayPal order.';
            throw new \RuntimeException($error);
        }

        return $response->json();
    }

    /**
     * @return array<string, mixed>
     */
    public function captureOrder(string $orderId): array
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->withHeaders([
                'Accept' => 'application/json',
            ])
            ->withBody('{}', 'application/json')
            ->post($this->baseUrl()."/v2/checkout/orders/{$orderId}/capture");

        if (! $response->successful()) {
            Log::error('PayPal Capture API Error Result: ', [
                'status' => $response->status(),
                'body' => $response->json(),
                'order_id' => $orderId,
            ]);
            $error = $response->json('message') ?? $response->json('error_description') ?? 'Unable to capture PayPal order.';
            throw new \RuntimeException($error);
        }

        return $response->json();
    }

    private function getAccessToken(): string
    {
        $clientId = business_config('paypal_client_id');
        $clientSecret = business_config('paypal_client_secret');

        if (! $clientId || ! $clientSecret) {
            throw new \RuntimeException('PayPal credentials are not configured.');
        }

        $response = Http::asForm()
            ->withBasicAuth($clientId, $clientSecret)
            ->post($this->baseUrl().'/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if (! $response->successful()) {
            $error = $response->json('error_description') ?? 'Unable to authenticate with PayPal.';
            throw new \RuntimeException($error);
        }

        $token = $response->json('access_token');

        if (! $token) {
            throw new \RuntimeException('PayPal access token missing.');
        }

        return $token;
    }

    private function baseUrl(): string
    {
        $environment = business_config('paypal_environment', 'sandbox');

        return $environment === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }
}
