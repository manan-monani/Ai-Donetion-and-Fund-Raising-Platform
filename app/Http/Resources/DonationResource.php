<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin \App\Models\Donation
 */
class DonationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $screenshotUrl = $this->screenshot_path ? Storage::url($this->screenshot_path) : null;

        return [
            'id' => $this->id,
            'campaign_id' => $this->campaign_id,
            'campaign' => $this->whenLoaded('campaign', function () {
                $coverImageUrl = $this->campaign?->cover_image ? Storage::url($this->campaign->cover_image) : null;

                return [
                    'id' => $this->campaign?->id,
                    'title' => $this->campaign?->title,
                    'slug' => $this->campaign?->slug,
                    'cover_image_url' => $coverImageUrl,
                    'collected_amount' => $this->campaign?->collected_amount,
                    'target_amount' => $this->campaign?->target_amount,
                ];
            }),
            'name' => $this->name,
            'phone' => $this->phone,
            'amount' => $this->amount,
            'currency_code' => $this->currency_code,
            'payment_method' => $this->payment_method?->value ?? $this->payment_method,
            'transaction_id' => $this->transaction_id,
            'screenshot_path' => $this->screenshot_path,
            'screenshot_url' => $screenshotUrl,
            'message' => $this->message,
            'is_anonymous' => $this->is_anonymous,
            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user?->id,
                    'name' => $this->user?->name,
                    'email' => $this->user?->email,
                    'profile_image' => $this->user?->profile_image ? \Illuminate\Support\Facades\Storage::url($this->user->profile_image) : null,
                ];
            }),
            'status' => $this->status?->value ?? $this->status,
            'bank_details' => $this->bank_details,
            'verified_at' => $this->verified_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
