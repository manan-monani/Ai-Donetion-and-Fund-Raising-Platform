<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DonationResource;
use App\Models\Donation;
use App\Services\DonationService;
use App\Services\Payments\PayPalOrderService;
use App\Services\Payments\StripeCheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(
        protected DonationService $donationService,
        protected PayPalOrderService $payPalOrderService,
        protected StripeCheckoutService $stripeCheckoutService
    ) {}

    public function capturePaypal(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_id' => 'required|string|max:255',
        ]);

        $donation = Donation::query()
            ->where('transaction_id', $data['order_id'])
            ->first();

        if (! $donation) {
            return response()->json([
                'message' => 'Donation not found for this PayPal order.',
            ], 404);
        }

        try {
            $capture = $this->payPalOrderService->captureOrder($data['order_id']);
            $status = $capture['status'] ?? null;

            if ($status === 'COMPLETED') {
                $this->donationService->verify($donation);
            }

            return response()->json([
                'message' => $status === 'COMPLETED'
                    ? 'PayPal payment captured successfully.'
                    : 'PayPal payment is still processing.',
                'status' => $status,
                'donation' => new DonationResource($donation->refresh()),
            ]);
        } catch (\Throwable $exception) {
            Log::error('PayPal Capture Error: '.$exception->getMessage(), [
                'exception' => $exception,
                'order_id' => $data['order_id'],
                'donation_id' => $donation->id,
            ]);

            return response()->json([
                'message' => 'Unable to capture PayPal payment: '.$exception->getMessage(),
            ], 500);
        }
    }

    public function confirmStripe(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_id' => 'required|string|max:255',
        ]);

        try {
            $session = $this->stripeCheckoutService->retrieveCheckoutSession($data['session_id']);
            $paymentStatus = $session['payment_status'] ?? null;
            $donationId = $session['client_reference_id'] ?? null;

            $donation = null;

            if ($donationId) {
                $donation = Donation::query()->find($donationId);
            }

            if (! $donation) {
                $donation = Donation::query()->where('transaction_id', $data['session_id'])->first();
            }

            if (! $donation) {
                return response()->json([
                    'message' => 'Donation not found for this Stripe session.',
                ], 404);
            }

            if ($paymentStatus === 'paid') {
                $this->donationService->verify($donation);
            }

            return response()->json([
                'message' => $paymentStatus === 'paid'
                    ? 'Stripe payment verified successfully.'
                    : 'Stripe payment is still processing.',
                'status' => $paymentStatus,
                'donation' => new DonationResource($donation->refresh()),
            ]);
        } catch (\Throwable $exception) {
            Log::error('Stripe Confirmation Error: '.$exception->getMessage(), [
                'exception' => $exception,
                'session_id' => $data['session_id'],
            ]);

            return response()->json([
                'message' => 'Unable to verify Stripe payment: '.$exception->getMessage(),
            ], 500);
        }
    }
}
