<?php

namespace App\Http\Controllers\Guest;

use App\Enums\CampaignStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\CampaignResource;
use App\Http\Resources\PublicDonationResource;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CampaignController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Campaign::query()->visible()->latest();

        if (! in_array($status, ['all', 'urgent', 'active', 'upcoming', 'completed'], true)) {
            $status = 'all';
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $campaigns = $query->paginate(9)->withQueryString();

        return Inertia::render('Guest/Pages/Campaigns/Index', [
            'campaigns' => CampaignResource::collection($campaigns),
            'filters' => [
                'status' => $status,
                'search' => $search,
            ],
        ]);
    }

    public function show(Campaign $campaign): Response
    {
        if (! in_array($campaign->status, [CampaignStatus::Urgent, CampaignStatus::Active, CampaignStatus::Upcoming, CampaignStatus::Completed], true)) {
            abort(404);
        }

        $campaign->load(['updates' => fn ($query) => $query->latest()]);

        $recentDonations = Donation::query()
            ->where('campaign_id', $campaign->id)
            ->where('status', 'verified')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Guest/Pages/Campaigns/Show', [
            'campaign' => CampaignResource::make($campaign)->resolve(),
            'recent_donations' => PublicDonationResource::collection($recentDonations),
        ]);
    }
}
