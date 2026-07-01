<?php

namespace App\Http\Controllers\Api\Admin;

use App\Constants\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCampaignUpdateRequest;
use App\Http\Resources\CampaignUpdateResource;
use App\Models\Campaign;
use App\Models\CampaignUpdate;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class CampaignUpdateController extends Controller
{
    public function store(StoreCampaignUpdateRequest $request, Campaign $campaign): JsonResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $update = $campaign->updates()->create($request->validated());

        return response()->json([
            'message' => 'Campaign update created successfully.',
            'update' => new CampaignUpdateResource($update),
        ], 201);
    }

    public function destroy(CampaignUpdate $campaignUpdate): JsonResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $campaignUpdate->delete();

        return response()->json([
            'message' => 'Campaign update deleted.',
        ]);
    }
}
