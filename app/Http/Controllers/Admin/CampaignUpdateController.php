<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCampaignUpdateRequest;
use App\Http\Resources\CampaignResource;
use App\Http\Resources\CampaignUpdateResource;
use App\Models\Campaign;
use App\Models\CampaignUpdate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class CampaignUpdateController extends Controller
{
    public function index(Campaign $campaign): Response
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $campaign->load(['updates' => fn ($query) => $query->latest()]);

        return Inertia::render('Admin/Campaigns/Updates', [
            'campaign' => new CampaignResource($campaign),
            'updates' => CampaignUpdateResource::collection($campaign->updates),
        ]);
    }

    public function store(StoreCampaignUpdateRequest $request, Campaign $campaign): RedirectResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $data = $request->validated();

        if ($request->hasFile('images')) {
            $data['images'] = collect($request->file('images'))
                ->map(fn ($file) => $file->store('campaign-updates', 'public'))
                ->values()
                ->toArray();
        }

        $campaign->updates()->create($data);

        return redirect()->back()->with('success', 'Campaign update added.');
    }

    public function update(StoreCampaignUpdateRequest $request, CampaignUpdate $campaignUpdate): RedirectResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $data = $request->validated();

        if ($request->hasFile('images')) {
            $data['images'] = collect($request->file('images'))
                ->map(fn ($file) => $file->store('campaign-updates', 'public'))
                ->values()
                ->toArray();
        }

        $campaignUpdate->update($data);

        return redirect()->back()->with('success', 'Campaign update updated.');
    }

    public function destroy(CampaignUpdate $campaignUpdate): RedirectResponse
    {
        Gate::authorize(Permissions::CAMPAIGN_MANAGEMENT);

        $campaignUpdate->delete();

        return redirect()->back()->with('success', 'Campaign update deleted.');
    }
}
