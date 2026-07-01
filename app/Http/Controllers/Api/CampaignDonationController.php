<?php

namespace App\Http\Controllers\Api;

use App\Enums\CampaignStatus;
use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guest\StoreDonationRequest;
use App\Http\Resources\DonationResource;
use App\Http\Resources\PublicDonationResource;
use App\Models\Campaign;
use App\Models\Donation;
use App\Services\DonationService;
use App\Services\Payments\PayPalOrderService;
use App\Services\Payments\StripeCheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CampaignDonationController extends Controller
{
    public function __construct(
        protected DonationService $donationService,
        protected StripeCheckoutService $stripeCheckoutService,
        protected PayPalOrderService $payPalOrderService
    ) {}

    public function store(StoreDonationRequest $request, Campaign $campaign): JsonResponse
    {
        if (! in_array($campaign->status, [CampaignStatus::Urgent, CampaignStatus::Active], true)) {
            return response()->json([
                'message' => 'Donations are only accepted for active or urgent campaigns.',
            ], 409);
        }

        $validated = $request->validated();
        $paymentMethod = $validated['payment_method'];
        $currencyCode = strtoupper((string) business_config('currency_code', 'USD'));

        if ($paymentMethod === PaymentMethod::Stripe->value && ! business_config('stripe_enabled')) {
            return response()->json([
                'message' => 'Stripe payments are not available right now.',
            ], 409);
        }

        if ($paymentMethod === PaymentMethod::Paypal->value && ! business_config('paypal_enabled')) {
            return response()->json([
                'message' => 'PayPal payments are not available right now.',
            ], 409);
        }

        if ($paymentMethod === PaymentMethod::Bank->value && ! business_config('bank_enabled', true)) {
            return response()->json([
                'message' => 'Bank transfers are not available right now.',
            ], 409);
        }

        $validated['currency_code'] = $currencyCode;

        if ($paymentMethod === PaymentMethod::Bank->value) {
            $donation = $this->donationService->create(
                $campaign,
                $validated,
                $request->file('screenshot')
            );

            return response()->json([
                'message' => 'Donation submitted successfully. Verification is pending.',
                'donation' => new DonationResource($donation),
            ], 201);
        }

        $validated['transaction_id'] = 'PENDING-'.Str::upper(Str::random(12));

        $donation = $this->donationService->create(
            $campaign,
            $validated,
            null
        );

        try {
            if ($paymentMethod === PaymentMethod::Stripe->value) {
                $successUrl = route('campaigns.show', $campaign->slug).'?stripe_session_id={CHECKOUT_SESSION_ID}&donation=success';
                $cancelUrl = route('campaigns.show', $campaign->slug).'?donation=cancel';

                $session = $this->stripeCheckoutService->createCheckoutSession(
                    $donation,
                    $campaign,
                    $currencyCode,
                    $successUrl,
                    $cancelUrl
                );

                $checkoutUrl = $session['url'] ?? null;

                if (! $checkoutUrl) {
                    throw new \RuntimeException('Stripe checkout URL missing.');
                }

                $donation->update([
                    'transaction_id' => $session['id'] ?? $donation->transaction_id,
                ]);

                return response()->json([
                    'redirect_url' => $checkoutUrl,
                    'donation' => new DonationResource($donation),
                ], 201);
            }

            if ($paymentMethod === PaymentMethod::Paypal->value) {
                $returnUrl = route('campaigns.show', $campaign->slug).'?paypal=return';
                $cancelUrl = route('campaigns.show', $campaign->slug).'?paypal=cancel';

                $order = $this->payPalOrderService->createOrder(
                    $donation,
                    $campaign,
                    $currencyCode,
                    $returnUrl,
                    $cancelUrl
                );

                $approveUrl = collect($order['links'] ?? [])
                    ->firstWhere('rel', 'approve')['href'] ?? null;

                if (! $approveUrl) {
                    throw new \RuntimeException('PayPal approval URL missing.');
                }

                $donation->update([
                    'transaction_id' => $order['id'] ?? $donation->transaction_id,
                ]);

                return response()->json([
                    'redirect_url' => $approveUrl,
                    'donation' => new DonationResource($donation),
                ], 201);
            }
        } catch (\Throwable $exception) {
            Log::error('Donation Payment Error: '.$exception->getMessage(), [
                'exception' => $exception,
                'donation_id' => $donation->id,
                'campaign_id' => $campaign->id,
            ]);

            $donation->delete();

            return response()->json([
                'message' => 'Unable to initialize payment: '.$exception->getMessage(),
            ], 500);
        }

        return response()->json([
            'message' => 'Unsupported payment method.',
        ], 422);
    }

    public function recent(Campaign $campaign): AnonymousResourceCollection
    {
        if (! in_array($campaign->status, [CampaignStatus::Urgent, CampaignStatus::Active, CampaignStatus::Completed], true)) {
            abort(404);
        }

        $donations = Donation::query()
            ->where('campaign_id', $campaign->id)
            ->where('status', 'verified')
            ->latest()
            ->limit(10)
            ->get();

        return PublicDonationResource::collection($donations);
    }
}
