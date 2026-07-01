<?php

namespace App\Constants;

class Permissions
{
    // Section: Overview
    public const SECTION_OVERVIEW = 'overview_section';

    public const DASHBOARD_VIEW = 'dashboard_view';

    public const ACTIVITY_LOG = 'activity_log';

    // Section: Fundraising
    public const SECTION_FUNDRAISING = 'fundraising_section';

    public const CAMPAIGN_MANAGEMENT = 'campaign_management';

    public const DONATION_MANAGEMENT = 'donation_management';

    // Section: Organization
    public const SECTION_ORGANIZATION = 'organization_section';

    public const BUSINESS_BRANDING = 'business_branding';

    public const BUSINESS_LOGIC = 'business_logic';

    public const LEGAL_MANAGEMENT = 'legal_management';

    // Section: Account
    public const SECTION_ACCOUNT = 'account_section';

    public const MEMBER_DIRECTORY = 'member_directory';

    public static function getAll(): array
    {
        return [
            self::SECTION_OVERVIEW => [
                'key' => self::SECTION_OVERVIEW,
                'label' => 'overview_section',
                'icon' => 'LayoutDashboard',
                'sub_modules' => [
                    self::DASHBOARD_VIEW => [
                        'label' => 'dashboard',
                        'description' => 'View system health and metrics',
                        'route' => 'admin.dashboard',
                        'icon' => 'LayoutDashboard',
                    ],
                    self::CAMPAIGN_MANAGEMENT => [
                        'label' => 'campaigns',
                        'description' => 'Create and manage fundraising campaigns',
                        'route' => 'admin.campaigns.index',
                        'icon' => 'Flag',
                    ],
                    self::DONATION_MANAGEMENT => [
                        'label' => 'donations',
                        'description' => 'Verify and manage donations',
                        'route' => 'admin.donations.index',
                        'icon' => 'HandCoins',
                    ],
                    self::MEMBER_DIRECTORY => [
                        'label' => 'member_directory',
                        'description' => 'Manage member identities and access levels',
                        'route' => 'admin.users.index',
                        'icon' => 'Users',
                    ],
                ],
            ],
            self::SECTION_ORGANIZATION => [
                'key' => self::SECTION_ORGANIZATION,
                'label' => 'organization',
                'icon' => 'Building2',
                'sub_modules' => [
                    self::BUSINESS_BRANDING => [
                        'label' => 'business_branding',
                        'description' => 'Manage organization visual identity',
                        'route' => 'admin.business.branding',
                        'icon' => 'Palette',
                    ],
                    self::BUSINESS_LOGIC => [
                        'label' => 'business_logic',
                        'description' => 'Manage business settings (Currency, Timezone, Country)',
                        'route' => 'admin.business.settings.index',
                        'icon' => 'Settings',
                    ],
                    self::LEGAL_MANAGEMENT => [
                        'label' => 'legal_management',
                        'description' => 'Manage legal documents (Privacy, Terms, etc.)',
                        'route' => 'admin.legal.index',
                        'icon' => 'Scale',
                    ],
                ],
            ],
            self::SECTION_ACCOUNT => [
                'key' => self::SECTION_ACCOUNT,
                'label' => 'account',
                'icon' => 'Users',
                'sub_modules' => [
                    self::ACTIVITY_LOG => [
                        'label' => 'activity_log',
                        'description' => 'View system activity logs and audit trail',
                        'route' => 'admin.activity_logs.index',
                        'icon' => 'History',
                    ],
                ],
            ],
        ];
    }
}
