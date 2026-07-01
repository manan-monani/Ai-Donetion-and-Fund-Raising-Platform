<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBusinessSettingsRequest;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class BusinessLogicController extends Controller
{
    public function __construct(protected \App\Services\BusinessSettingService $businessSettingService) {}

    public function index()
    {
        Gate::authorize(Permissions::BUSINESS_LOGIC);

        $settings = $this->businessSettingService->getSettings([
            'currency_symbol',
            'currency_code',
            'timezone',
            'country',
            'language',
            'stripe_enabled',
            'stripe_environment',
            'stripe_public_key',
            'stripe_secret_key',
            'paypal_enabled',
            'paypal_environment',
            'paypal_client_id',
            'paypal_client_secret',
            'bank_enabled',
            'bank_name',
            'bank_account_name',
            'bank_account_number',
            'bank_swift_code',
            'bank_routing_number',
            'bank_instructions',
            'bank_accounts',
        ]);

        return Inertia::render('Admin/Business/BusinessLogic', [
            'settings' => [
                'currency_symbol' => $settings->get('currency_symbol', '$'),
                'currency_code' => $settings->get('currency_code', 'USD'),
                'timezone' => $settings->get('timezone', 'UTC'),
                'country' => $settings->get('country', ''),
                'language' => $settings->get('language', 'en'),
                'stripe_enabled' => $settings->get('stripe_enabled', false),
                'stripe_environment' => $settings->get('stripe_environment', 'test'),
                'stripe_public_key' => $settings->get('stripe_public_key', ''),
                'stripe_secret_key' => $settings->get('stripe_secret_key', ''),
                'paypal_enabled' => $settings->get('paypal_enabled', false),
                'paypal_environment' => $settings->get('paypal_environment', 'sandbox'),
                'paypal_client_id' => $settings->get('paypal_client_id', ''),
                'paypal_client_secret' => $settings->get('paypal_client_secret', ''),
                'bank_enabled' => $settings->get('bank_enabled', true),
                'bank_name' => $settings->get('bank_name', ''),
                'bank_account_name' => $settings->get('bank_account_name', ''),
                'bank_account_number' => $settings->get('bank_account_number', ''),
                'bank_swift_code' => $settings->get('bank_swift_code', ''),
                'bank_routing_number' => $settings->get('bank_routing_number', ''),
                'bank_instructions' => $settings->get('bank_instructions', ''),
                'bank_accounts' => json_decode($settings->get('bank_accounts', '[]'), true),
            ],
        ]);
    }

    public function update(UpdateBusinessSettingsRequest $request)
    {
        Gate::authorize(Permissions::BUSINESS_LOGIC);

        $validated = $request->validated();

        $this->businessSettingService->updateSettings($validated);

        return back()->with('success', 'Business settings updated successfully.');
    }
}
