<?php

namespace App\Http\Controllers\Api\Admin;

use App\Constants\Permissions;
use App\Enums\DonationStatus;
use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilterDonationRequest;
use App\Http\Resources\DonationResource;
use App\Models\Donation;
use App\Services\DonationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class DonationController extends Controller
{
    public function __construct(protected DonationService $donationService) {}

    public function index(FilterDonationRequest $request): AnonymousResourceCollection
    {
        Gate::authorize(Permissions::DONATION_MANAGEMENT);

        $filters = $request->validated();

        $query = Donation::query()->with('campaign:id,title,slug');

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['campaign_id'])) {
            $query->where('campaign_id', $filters['campaign_id']);
        }

        return DonationResource::collection($query->latest()->paginate(20));
    }

    public function verify(Donation $donation): JsonResponse
    {
        Gate::authorize(Permissions::DONATION_MANAGEMENT);

        if ($donation->payment_method !== PaymentMethod::Bank) {
            return response()->json([
                'message' => 'Only bank transfers require manual verification.',
            ], 409);
        }

        if ($donation->status === DonationStatus::Verified) {
            return response()->json([
                'message' => 'Donation is already verified.',
                'donation' => new DonationResource($donation),
            ]);
        }

        if ($donation->status === DonationStatus::Rejected) {
            return response()->json([
                'message' => 'Rejected donations cannot be verified.',
            ], 409);
        }

        $updatedDonation = $this->donationService->verify($donation);

        return response()->json([
            'message' => 'Donation verified successfully.',
            'donation' => new DonationResource($updatedDonation),
        ]);
    }

    public function reject(Donation $donation): JsonResponse
    {
        Gate::authorize(Permissions::DONATION_MANAGEMENT);

        if ($donation->payment_method !== PaymentMethod::Bank) {
            return response()->json([
                'message' => 'Only bank transfers can be manually rejected.',
            ], 409);
        }

        if ($donation->status === DonationStatus::Rejected) {
            return response()->json([
                'message' => 'Donation is already rejected.',
                'donation' => new DonationResource($donation),
            ]);
        }

        if ($donation->status === DonationStatus::Verified) {
            return response()->json([
                'message' => 'Verified donations cannot be rejected.',
            ], 409);
        }

        $updatedDonation = $this->donationService->reject($donation);

        return response()->json([
            'message' => 'Donation rejected.',
            'donation' => new DonationResource($updatedDonation),
        ]);
    }
}
