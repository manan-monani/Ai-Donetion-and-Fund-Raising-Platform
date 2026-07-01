<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Permissions;
use App\Enums\DonationStatus;
use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilterDonationRequest;
use App\Http\Resources\DonationResource;
use App\Models\Campaign;
use App\Models\Donation;
use App\Services\DonationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DonationController extends Controller
{
    public function __construct(protected DonationService $donationService) {}

    public function index(FilterDonationRequest $request): Response|\Symfony\Component\HttpFoundation\StreamedResponse
    {
        Gate::authorize(Permissions::DONATION_MANAGEMENT);

        $filters = $request->validated();

        $query = Donation::query()->with(['campaign:id,title,slug', 'user']);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['campaign_id'])) {
            $query->where('campaign_id', $filters['campaign_id']);
        }

        if (! empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        if (! empty($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (! empty($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        if (empty($filters['start_date']) && empty($filters['end_date']) && ! empty($filters['date_range'])) {
            $query->when($filters['date_range'] === 'today', fn ($q) => $q->whereDate('created_at', today()))
                ->when($filters['date_range'] === 'week', fn ($q) => $q->where('created_at', '>=', now()->subWeek()))
                ->when($filters['date_range'] === 'month', fn ($q) => $q->where('created_at', '>=', now()->subMonth()));
        }

        if (($filters['export'] ?? null) === 'csv') {
            $fileName = 'donations_'.date('Y-m-d_H-i-s').'.csv';

            return response()->streamDownload(function () use ($query) {
                $file = fopen('php://output', 'w');

                fputcsv($file, ['ID', 'Date', 'Campaign', 'Donor Name', 'Donor Email', 'Donor Phone', 'Amount', 'Currency', 'Payment Method', 'Status', 'Transaction ID']);

                $query->chunk(100, function ($donations) use ($file) {
                    foreach ($donations as $donation) {
                        fputcsv($file, [
                            $donation->id,
                            $donation->created_at ? $donation->created_at->format('Y-m-d H:i:s') : '-',
                            $donation->campaign?->title ?? '-',
                            $donation->is_anonymous ? 'Anonymous' : ($donation->user?->name ?? $donation->name ?? '-'),
                            $donation->is_anonymous ? '-' : ($donation->user?->email ?? '-'),
                            $donation->is_anonymous ? '-' : ($donation->user?->phone ?? $donation->phone ?? '-'),
                            $donation->amount,
                            $donation->currency_code,
                            $donation->payment_method?->value ?? '-',
                            $donation->status->value ?? '-',
                            $donation->transaction_id ?? '-',
                        ]);
                    }
                });

                fclose($file);
            }, $fileName, [
                'Content-type' => 'text/csv',
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
            ]);
        }

        $donations = $query->latest()->paginate(20)->withQueryString();

        return Inertia::render('Admin/Donations/Index', [
            'donations' => DonationResource::collection($donations),
            'campaigns' => Campaign::query()->select('id', 'title')->orderBy('title')->get(),
            'filters' => $filters,
        ]);
    }

    public function verify(Donation $donation): RedirectResponse
    {
        Gate::authorize(Permissions::DONATION_MANAGEMENT);

        if ($donation->payment_method !== PaymentMethod::Bank) {
            return redirect()->back()->with('error', 'Only bank transfers require manual verification.');
        }

        if ($donation->status === DonationStatus::Verified) {
            return redirect()->back()->with('warning', 'Donation is already verified.');
        }

        if ($donation->status === DonationStatus::Rejected) {
            return redirect()->back()->with('error', 'Rejected donations cannot be verified.');
        }

        $this->donationService->verify($donation);

        return redirect()->back()->with('success', 'Donation verified successfully.');
    }

    public function reject(Donation $donation): RedirectResponse
    {
        Gate::authorize(Permissions::DONATION_MANAGEMENT);

        if ($donation->payment_method !== PaymentMethod::Bank) {
            return redirect()->back()->with('error', 'Only bank transfers can be manually rejected.');
        }

        if ($donation->status === DonationStatus::Rejected) {
            return redirect()->back()->with('warning', 'Donation is already rejected.');
        }

        if ($donation->status === DonationStatus::Verified) {
            return redirect()->back()->with('error', 'Verified donations cannot be rejected.');
        }

        $this->donationService->reject($donation);

        return redirect()->back()->with('success', 'Donation rejected.');
    }
}
