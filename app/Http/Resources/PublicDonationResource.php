<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Donation
 */
class PublicDonationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isAnonymous = (bool) $this->is_anonymous;

        return [
            'id' => $this->id,
            'name' => $isAnonymous ? 'Anonymous' : $this->name,
            'amount' => $this->amount,
            'message' => $isAnonymous ? null : $this->message,
            'is_anonymous' => $this->is_anonymous,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
