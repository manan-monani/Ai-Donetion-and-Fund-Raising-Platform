<?php

namespace App\Http\Controllers\Api\Admin;

use App\Constants\Permissions;
use App\Enums\CampaignStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCampaignRequest;
use App\Http\Requests\Admin\UpdateCampaignRequest;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;
use App\Services\CampaignService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Gate;

class CampaignController extends Controller
{
    public function __construct(protected CampaignService $campaignService) {}

    public function store(StoreCampaignRequest $request): JsonResource
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $campaign = $this->campaignService->create(
            $request->validated(),
            $request->file('cover_image')
        );

        return new CampaignResource($campaign);
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign): JsonResource
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $campaign = $this->campaignService->update(
            $campaign,
            $request->validated(),
            $request->file('cover_image')
        );

        return new CampaignResource($campaign);
    }

    public function publish(Campaign $campaign): JsonResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        if ($campaign->status !== CampaignStatus::Upcoming) {
            return response()->json([
                'message' => 'Only upcoming campaigns can be published.',
            ], 409);
        }

        $campaign = $this->campaignService->publish($campaign);

        return response()->json([
            'message' => 'Campaign published successfully.',
            'campaign' => new CampaignResource($campaign),
        ]);
    }

    public function complete(Campaign $campaign): JsonResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        if (! in_array($campaign->status, [CampaignStatus::Active, CampaignStatus::Urgent], true)) {
            return response()->json([
                'message' => 'Only active or urgent campaigns can be completed.',
            ], 409);
        }

        $campaign = $this->campaignService->complete($campaign);

        return response()->json([
            'message' => 'Campaign marked as completed.',
            'campaign' => new CampaignResource($campaign),
        ]);
    }
}
