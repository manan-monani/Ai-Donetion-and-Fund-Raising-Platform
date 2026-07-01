<?php

namespace App\Http\Controllers\Api;

use App\Enums\CampaignStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\CampaignUpdateResource;
use App\Models\Campaign;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CampaignUpdateController extends Controller
{
    public function index(Campaign $campaign): AnonymousResourceCollection
    {
        if (! in_array($campaign->status, [CampaignStatus::Urgent, CampaignStatus::Active, CampaignStatus::Upcoming, CampaignStatus::Completed], true)) {
            abort(404);
        }

        $updates = $campaign->updates()->latest()->get();

        return CampaignUpdateResource::collection($updates);
    }
}
