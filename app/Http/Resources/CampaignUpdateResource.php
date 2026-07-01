<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\CampaignUpdate
 */
class CampaignUpdateResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'images' => collect($this->images ?? [])->map(fn ($path) => asset("storage/{$path}"))->values()->toArray(),
            'video_url' => $this->video_url,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
