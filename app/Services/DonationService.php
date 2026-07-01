<?php

namespace App\Services;

use App\Enums\DonationStatus;
use App\Models\Campaign;
use App\Models\Donation;
use App\Traits\UploadsMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class DonationService
{
    use UploadsMedia;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(Campaign $campaign, array $data, ?UploadedFile $screenshot): Donation
    {
        $payload = $this->sanitizePayload($data);
        $payload['campaign_id'] = $campaign->id;
        $payload['status'] = DonationStatus::Pending;
        $payload['user_id'] = auth()->id();

        if ($screenshot) {
            $payload['screenshot_path'] = $this->uploadOne($screenshot, 'donations');
        }

        $donation = Donation::create($payload);

        $admins = \App\Models\User::whereIn('type', [
            \App\Enums\UserType::SUPER_ADMIN,
            \App\Enums\UserType::ADMIN,
        ])->get();

        if ($admins->isNotEmpty()) {
            $notificationService = app(\App\Services\NotificationService::class);

            foreach ($admins as $admin) {
                $notificationService->info(
                    userId: $admin->id,
                    title: 'New Donation Received',
                    description: "A new donation of {$donation->amount} {$donation->currency_code} has been made to campaign: {$campaign->title}.",
                    actionUrl: route('admin.donations.index')
                );
            }
        }

        return $donation;
    }

    public function verify(Donation $donation): Donation
    {
        DB::transaction(function () use ($donation) {
            $lockedDonation = Donation::whereKey($donation->id)->lockForUpdate()->first();

            if (! $lockedDonation || $lockedDonation->status !== DonationStatus::Pending) {
                return;
            }

            $lockedDonation->update([
                'status' => DonationStatus::Verified,
                'verified_at' => now(),
            ]);

            $campaign = Campaign::whereKey($lockedDonation->campaign_id)->lockForUpdate()->first();

            if ($campaign) {
                $campaign->increment('collected_amount', $lockedDonation->amount);
            }
        });

        return $donation->refresh();
    }

    public function reject(Donation $donation): Donation
    {
        if ($donation->status !== DonationStatus::Pending) {
            return $donation;
        }

        $donation->update(['status' => DonationStatus::Rejected]);

        return $donation;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function sanitizePayload(array $data): array
    {
        return [
            'name' => $data['name'] ?? null,
            'phone' => $data['phone'] ?? null,
            'amount' => $data['amount'] ?? null,
            'currency_code' => $data['currency_code'] ?? business_config('currency_code', 'USD'),
            'payment_method' => $data['payment_method'] ?? null,
            'transaction_id' => $data['transaction_id'] ?? null,
            'message' => $data['message'] ?? null,
            'is_anonymous' => $data['is_anonymous'] ?? false,
            'bank_details' => $data['bank_details'] ?? null,
        ];
    }
}
