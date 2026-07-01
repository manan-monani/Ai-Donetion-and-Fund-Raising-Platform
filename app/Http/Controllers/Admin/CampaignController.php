<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Permissions;
use App\Enums\CampaignStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCampaignRequest;
use App\Http\Requests\Admin\UpdateCampaignRequest;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;
use App\Services\CampaignService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class CampaignController extends Controller
{
    public function __construct(protected CampaignService $campaignService) {}

    public function index(Request $request): Response
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $status = $request->query('status');

        $query = Campaign::query()->latest();

        if (in_array($status, ['urgent', 'active', 'upcoming', 'completed'], true)) {
            $query->where('status', $status);
        }

        $campaigns = $query->paginate(12)->withQueryString();

        return Inertia::render('Admin/Campaigns/Index', [
            'campaigns' => CampaignResource::collection($campaigns),
            'filters' => [
                'status' => $status,
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        return Inertia::render('Admin/Campaigns/Create');
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $campaign = $this->campaignService->create(
            $request->validated(),
            $request->file('cover_image'),
            $request->file('images') ?? []
        );

        return redirect()
            ->route('admin.campaigns.edit', $campaign)
            ->with('success', 'Campaign created successfully.');
    }

    public function edit(Campaign $campaign): Response
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $campaign->load(['updates' => fn ($query) => $query->latest()]);

        return Inertia::render('Admin/Campaigns/Edit', [
            'campaign' => new CampaignResource($campaign),
        ]);
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $this->campaignService->update(
            $campaign,
            $request->validated(),
            $request->file('cover_image'),
            $request->file('images') ?? [],
            $request->input('keep_images') ?? []
        );

        return redirect()
            ->back()
            ->with('success', 'Campaign updated successfully.');
    }

    public function publish(Campaign $campaign): RedirectResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        if ($campaign->status !== CampaignStatus::Upcoming) {
            return redirect()->back()->with('error', 'Only upcoming campaigns can be published.');
        }

        $this->campaignService->publish($campaign);

        return redirect()->back()->with('success', 'Campaign published successfully.');
    }

    public function complete(Campaign $campaign): RedirectResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        if (! in_array($campaign->status, [CampaignStatus::Active, CampaignStatus::Urgent], true)) {
            return redirect()->back()->with('error', 'Only active or urgent campaigns can be completed.');
        }

        $this->campaignService->complete($campaign);

        return redirect()->back()->with('success', 'Campaign marked as completed.');
    }
}
