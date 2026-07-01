<?php

namespace App\Http\Controllers\Donor;

use App\Enums\DonationStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\DonationResource;
use App\Models\Donation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        $donationsBase = Donation::query()
            ->where('user_id', $user->id);

        $stats = [
            'total_donations' => (clone $donationsBase)->count(),
            'total_amount' => (clone $donationsBase)->sum('amount'),
            'verified_amount' => (clone $donationsBase)->where('status', DonationStatus::Verified)->sum('amount'),
            'pending_count' => (clone $donationsBase)->where('status', DonationStatus::Pending)->count(),
            'campaigns_supported' => (clone $donationsBase)->distinct('campaign_id')->count('campaign_id'),
        ];

        $donations = $donationsBase
            ->with('campaign:id,title,slug,cover_image,collected_amount,target_amount')
            ->latest()
            ->paginate(10);

        return Inertia::render('Donor/Pages/Dashboard', [
            'stats' => $stats,
            'donations' => DonationResource::collection($donations),
        ]);
    }
}
