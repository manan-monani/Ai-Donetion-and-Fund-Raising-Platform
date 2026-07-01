<?php

namespace App\Services;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Traits\UploadsMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class CampaignService
{
    use UploadsMedia;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $coverImage, array $images = []): Campaign
    {
        $payload = $this->sanitizePayload($data);
        $payload['slug'] = $this->makeUniqueSlug($payload['slug'] ?? $payload['title']);
        $payload['status'] = $payload['status'] ?? CampaignStatus::Upcoming;

        if ($coverImage) {
            $payload['cover_image'] = $this->uploadOne($coverImage, 'campaigns');
        }

        if (! empty($images)) {
            $payload['images'] = $this->uploadMany($images, 'campaigns');
        }

        return Campaign::create($payload);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Campaign $campaign, array $data, ?UploadedFile $coverImage, array $newImages = [], array $keepImages = []): Campaign
    {
        $payload = $this->sanitizePayload($data);

        if ($coverImage) {
            if ($campaign->cover_image) {
                $this->deleteOne($campaign->cover_image);
            }
            $payload['cover_image'] = $this->uploadOne($coverImage, 'campaigns');
        }

        // Handle Gallery Images
        $existingImages = $campaign->images ?? [];

        // If the 'keep_images' key exists in data (even if empty), we manage the gallery.
        // If it's not present at all, we might be doing a partial update of other fields.
        if (isset($data['keep_images']) || ! empty($newImages)) {
            $toDelete = array_diff($existingImages, $keepImages);
            if (! empty($toDelete)) {
                $this->deleteMany($toDelete);
            }

            $newPaths = ! empty($newImages) ? $this->uploadMany($newImages, 'campaigns') : [];
            $payload['images'] = array_merge($keepImages, $newPaths);
        }

        $campaign->update($payload);

        return $campaign;
    }

    public function publish(Campaign $campaign): Campaign
    {
        if ($campaign->status !== CampaignStatus::Upcoming) {
            return $campaign;
        }

        $campaign->update(['status' => CampaignStatus::Active]);

        return $campaign;
    }

    public function complete(Campaign $campaign): Campaign
    {
        if (! in_array($campaign->status, [CampaignStatus::Active, CampaignStatus::Urgent], true)) {
            return $campaign;
        }

        $campaign->update(['status' => CampaignStatus::Completed]);

        return $campaign;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function sanitizePayload(array $data): array
    {
        return [
            'title' => $data['title'] ?? null,
            'slug' => $data['slug'] ?? null,
            'description' => $data['description'] ?? null,
            'target_amount' => $data['target_amount'] ?? null,
            'deadline' => $data['deadline'] ?? null,
            'status' => $data['status'] ?? null,
            'video_url' => $data['video_url'] ?? null,
        ];
    }

    protected function makeUniqueSlug(string $value): string
    {
        $baseSlug = Str::slug($value);
        $slug = $baseSlug;
        $suffix = 2;

        while (Campaign::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
