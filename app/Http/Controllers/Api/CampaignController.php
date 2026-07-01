<?php

namespace App\Http\Controllers\Api;

use App\Enums\CampaignStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $status = $request->query('status');

        $query = Campaign::query()->visible()->latest();

        if (in_array($status, ['urgent', 'active', 'upcoming', 'completed'], true)) {
            $query->where('status', $status);
        }

        return CampaignResource::collection($query->paginate(12));
    }

    public function show(Campaign $campaign): JsonResource
    {
        if (! in_array($campaign->status, [CampaignStatus::Urgent, CampaignStatus::Active, CampaignStatus::Upcoming, CampaignStatus::Completed], true)) {
            abort(404);
        }

        $campaign->load(['updates' => fn ($query) => $query->latest()]);

        return new CampaignResource($campaign);
    }
}
