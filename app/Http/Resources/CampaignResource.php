<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin \App\Models\Campaign
 */
class CampaignResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $coverImageUrl = $this->cover_image ? Storage::disk('public')->url($this->cover_image) : null;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'target_amount' => $this->target_amount,
            'collected_amount' => $this->collected_amount,
            'cover_image' => $this->cover_image,
            'cover_image_url' => $coverImageUrl,
            'images' => $this->images ? collect($this->images)->map(fn ($path) => Storage::disk('public')->url($path))->toArray() : [],
            'image_paths' => $this->images ?? [],
            'video_url' => $this->video_url,
            'status' => $this->status?->value ?? $this->status,
            'deadline' => $this->deadline?->format('Y-m-d'),
            'created_at' => $this->created_at?->toISOString(),
            'updates' => CampaignUpdateResource::collection($this->whenLoaded('updates')),
        ];
    }
}
