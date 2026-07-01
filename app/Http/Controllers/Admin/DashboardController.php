<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DonationStatus;
use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Resources\DonationResource;
use App\Models\Campaign;
use App\Models\Donation;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $pendingCount = Donation::query()
            ->where('status', DonationStatus::Pending)
            ->where('payment_method', PaymentMethod::Bank)
            ->count();

        $verifiedAmount = Donation::query()
            ->where('status', DonationStatus::Verified)
            ->sum('amount');

        $campaignsCount = Campaign::query()
            ->active()
            ->count();

        $pendingDonations = Donation::query()
            ->with('campaign:id,title,slug')
            ->where('status', DonationStatus::Pending)
            ->where('payment_method', PaymentMethod::Bank)
            ->latest()
            ->limit(5)
            ->get();

        $campaignProgress = Campaign::query()
            ->active()
            ->select('id', 'title', 'collected_amount', 'target_amount')
            ->whereNotNull('target_amount')
            ->where('target_amount', '>', 0)
            ->latest()
            ->limit(3)
            ->get()
            ->map(function (Campaign $campaign) {
                $targetAmount = (float) $campaign->target_amount;
                $collectedAmount = (float) $campaign->collected_amount;
                $percentage = $targetAmount > 0 ? (int) round(($collectedAmount / $targetAmount) * 100) : 0;

                return [
                    'id' => $campaign->id,
                    'title' => $campaign->title,
                    'percentage' => min($percentage, 100),
                ];
            });

        return Inertia::render('Admin/Pages/Dashboard', [
            'stats' => [
                'pending_donations' => $pendingCount,
                'verified_amount' => $verifiedAmount,
                'campaigns_count' => $campaignsCount,
            ],
            'pending_donations' => DonationResource::collection($pendingDonations),
            'campaign_progress' => $campaignProgress,
            'activity_logs' => \App\Models\ActivityLog::query()
                ->latest()
                ->limit(3)
                ->get()
                ->map(fn ($log) => [
                    'id' => $log->id,
                    'description' => $log->description,
                    'time' => $log->created_at->diffForHumans(),
                ]),
        ]);
    }
}
