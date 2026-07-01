<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $permissions = [];

        if ($user) {
            if ($user->isSuperAdmin()) {
                $permissions = ['*'];
            } else {
                // Direct query to bypass Eloquent relationship loading issues
                $permissions = \Illuminate\Support\Facades\DB::table('user_roles')
                    ->join('role_permissions', 'user_roles.role_id', '=', 'role_permissions.role_id')
                    ->join('permissions', 'role_permissions.permission_id', '=', 'permissions.id')
                    ->where('user_roles.user_id', $user->id)
                    ->distinct()
                    ->pluck('permissions.name')
                    ->all();
            }
        }

        $settings = \App\Models\BusinessSetting::all()->pluck('value', 'key')->toArray();
        $hiddenSettings = [
            'stripe_secret_key',
            'paypal_client_secret',
        ];

        $publicSettings = Arr::except($settings, $hiddenSettings);

        // Format storage URLs
        $imageKeys = ['logo_url', 'favicon_url', 'cover_url'];
        foreach ($imageKeys as $imageKey) {
            if (isset($publicSettings[$imageKey]) && $publicSettings[$imageKey] && ! str_starts_with($publicSettings[$imageKey], 'http')) {
                $publicSettings[$imageKey] = '/storage/'.$publicSettings[$imageKey];
            }
        }

        if (isset($publicSettings['bank_accounts']) && is_string($publicSettings['bank_accounts'])) {
            $publicSettings['bank_accounts'] = json_decode($publicSettings['bank_accounts'], true) ?? [];
        }

        // Ensure defaults match organization setup (6amTech/6amFund)
        $publicSettings['currency_symbol'] = $publicSettings['currency_symbol'] ?? '$';
        $publicSettings['currency_code'] = $publicSettings['currency_code'] ?? 'USD';

        $publicSettings['business_name'] = ($publicSettings['business_name'] ?? '') ?: '6amFund';
        $publicSettings['tagline'] = ($publicSettings['tagline'] ?? '') ?: 'Direct Action. Verified Impact. Total Transparency.';
        $publicSettings['industry'] = ($publicSettings['industry'] ?? '') ?: 'Nonprofit & Fundraising';
        $publicSettings['logo_url'] = ($publicSettings['logo_url'] ?? '') ?: '/images/logo.png';
        $publicSettings['cover_url'] = ($publicSettings['cover_url'] ?? '') ?: '/images/cover.png';
        $publicSettings['favicon_url'] = ($publicSettings['favicon_url'] ?? '') ?: $publicSettings['logo_url'];

        return [
            ...parent::share($request),
            'name' => $publicSettings['business_name'],
            'auth' => [
                'user' => $user,
                'is_super_admin' => $user?->isSuperAdmin() ?? false,
                'permissions' => $permissions,
                'available_permissions' => collect(\App\Constants\Permissions::getAll())->map(function ($section) {
                    if (isset($section['sub_modules'])) {
                        $section['sub_modules'] = collect($section['sub_modules'])->map(function ($module, $key) {
                            if (isset($module['route'])) {
                                try {
                                    $module['url'] = route($module['route']);
                                } catch (\Exception $e) {
                                    $module['url'] = '#'; // Fallback to avoid crash
                                }
                            }

                            // Inject counts for specific modules
                            if ($key === \App\Constants\Permissions::CAMPAIGN_MANAGEMENT) {
                                $module['count'] = \App\Models\Campaign::count();
                            } elseif ($key === \App\Constants\Permissions::DONATION_MANAGEMENT) {
                                $module['count'] = \App\Models\Donation::count();
                            } elseif ($key === \App\Constants\Permissions::ACTIVITY_LOG) {
                                $module['count'] = \App\Models\ActivityLog::count();
                            } elseif ($key === \App\Constants\Permissions::MEMBER_DIRECTORY) {
                                $module['count'] = \App\Models\User::count();
                            }

                            return $module;
                        })->toArray();
                    }

                    return $section;
                })->toArray(),
            ],
            'branding' => array_merge(config('branding.theme'), [
                'business_settings' => $publicSettings,
            ]),
            'app_mode' => env('APP_MODE', 'live'),
            'locale' => app()->getLocale(),
            'translations' => file_exists(lang_path(app()->getLocale().'.json'))
                ? json_decode(file_get_contents(lang_path(app()->getLocale().'.json')), true)
                : [],
            'csrf_token' => csrf_token(),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
            ],
        ];
    }
}
