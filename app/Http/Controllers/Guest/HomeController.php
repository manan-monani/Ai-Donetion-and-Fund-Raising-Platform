<?php

namespace App\Http\Controllers\Guest;

use App\Enums\DonationStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;
use App\Models\Donation;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $campaigns = Campaign::query()
            ->active()
            ->latest()
            ->limit(6)
            ->get();

        $verifiedDonations = Donation::query()->where('status', DonationStatus::Verified);

        return Inertia::render('Guest/Pages/Home', [
            'campaigns' => CampaignResource::collection($campaigns),
            'stats' => [
                'verified_amount' => $verifiedDonations->sum('amount'),
                'donor_count' => $verifiedDonations->count(),
                'active_campaigns' => Campaign::query()->active()->count(),
            ],
        ]);
    }
}
