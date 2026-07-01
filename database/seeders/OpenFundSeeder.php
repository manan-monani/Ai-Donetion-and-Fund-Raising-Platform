<?php

namespace Database\Seeders;

use App\Constants\Permissions;
use App\Enums\CampaignStatus;
use App\Enums\DonationStatus;
use App\Enums\PaymentMethod;
use App\Enums\UserType;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OpenFundSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command?->info('Seeding OpenFund demo data...');

        [$adminRole, $donorRole] = $this->seedRolesAndPermissions();
        $users = $this->seedUsers($adminRole, $donorRole);
        $campaigns = $this->seedCampaigns();
        $donationCount = $this->seedDonations($campaigns, $users['donors']);

        $this->command?->info('OpenFund demo data ready.');
        $this->command?->info('Admin: admin@admin.com / 12345678');
        $this->command?->info('Donors: donor1@donor.com - donor30@donor.com / 12345678');
        $this->command?->info('Campaigns: '.count($campaigns).', Donations: '.$donationCount);
    }

    /**
     * @return array{0: Role, 1: Role}
     */
    private function seedRolesAndPermissions(): array
    {
        $adminRole = Role::updateOrCreate(
            ['name' => 'admin'],
            ['description' => 'Full access to manage the platform.']
        );

        $donorRole = Role::updateOrCreate(
            ['name' => 'donor'],
            ['description' => 'Donor account with limited access.']
        );

        $permissionIds = collect($this->permissionNames())
            ->map(fn (string $name) => Permission::updateOrCreate(['name' => $name])->id)
            ->all();

        $adminRole->permissions()->sync($permissionIds);
        $donorRole->permissions()->sync([]);

        return [$adminRole, $donorRole];
    }

    /**
     * @return array<int, string>
     */
    private function permissionNames(): array
    {
        $permissions = [];

        foreach (Permissions::getAll() as $sectionKey => $section) {
            $permissions[] = $sectionKey;

            if (isset($section['sub_modules'])) {
                foreach ($section['sub_modules'] as $permissionKey => $module) {
                    $permissions[] = $permissionKey;
                }
            }
        }

        return array_values(array_unique($permissions));
    }

    /**
     * @return array{admin: User, donors: array<int, User>}
     */
    private function seedUsers(Role $adminRole, Role $donorRole): array
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('12345678'),
                'type' => UserType::ADMIN,
                'status' => 'active',
            ]
        );

        $admin->roles()->sync([$adminRole->id]);
        $admin->adminProfile()->updateOrCreate([], [
            'employee_id' => 'ADM-0001',
            'department' => 'Operations',
            'designation' => 'Platform Administrator',
            'phone' => '+1-202-555-0100',
        ]);

        $names = $this->donorNames();
        $cities = [
            'Seattle',
            'Austin',
            'Denver',
            'Chicago',
            'Atlanta',
            'Raleigh',
            'Phoenix',
            'Miami',
            'Boston',
            'San Diego',
        ];
        $streets = [
            'Maple',
            'Oak',
            'Pine',
            'Cedar',
            'Elm',
            'Willow',
            'Birch',
            'Aspen',
            'Spruce',
            'Walnut',
        ];

        $donors = [];

        foreach ($names as $index => $name) {
            $phone = sprintf('+1-202-555-01%02d', $index + 1);
            $address = (120 + ($index * 3)).' '.$streets[$index % count($streets)].' St';
            $city = $cities[$index % count($cities)];
            $email = 'donor'.($index + 1).'@donor.com';

            $donor = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'phone' => $phone,
                    'password' => Hash::make('12345678'),
                    'type' => UserType::DONOR,
                    'status' => 'active',
                ]
            );

            $donor->roles()->sync([$donorRole->id]);
            $donor->donorProfile()->updateOrCreate([], [
                'phone' => $phone,
                'address' => $address,
                'city' => $city,
            ]);

            $donors[] = $donor;
        }

        return [
            'admin' => $admin,
            'donors' => $donors,
        ];
    }

    /**
     * @return array<int, string>
     */
    private function donorNames(): array
    {
        return [
            'Ava Thompson',
            'Noah Patel',
            'Mia Hernandez',
            'Liam Brooks',
            'Sophia Nguyen',
            'Ethan Reynolds',
            'Isabella Khan',
            'Mason Parker',
            'Amelia Foster',
            'Lucas Rivera',
            'Harper Chen',
            'Elijah Davis',
            'Ella Martin',
            'James Wilson',
            'Charlotte Kim',
            'Benjamin Scott',
            'Grace Sullivan',
            'Alexander Wright',
            'Chloe Hughes',
            'Daniel Morgan',
            'Lily Carter',
            'Michael Price',
            'Zoe Collins',
            'Henry Murphy',
            'Aria Bennett',
            'Samuel Ortiz',
            'Nora Phillips',
            'Jack Richardson',
            'Layla Ahmed',
            'Oliver Stevens',
        ];
    }

    /**
     * @return array<int, Campaign>
     */
    private function seedCampaigns(): array
    {
        $imagePaths = $this->seedCampaignImages();

        $campaigns = [
            [
                'title' => 'Emergency Neonatal Care Unit Upgrade',
                'description' => 'Upgrade critical neonatal equipment and staff training to reduce preventable infant mortality in regional hospitals.',
                'target_amount' => 180000,
                'status' => CampaignStatus::Urgent,
                'deadline' => now()->addDays(14),
            ],
            [
                'title' => 'Community Solar Microgrid for Rural Clinics',
                'description' => 'Install a resilient solar microgrid so remote clinics can keep vaccines cold and power life-saving devices 24/7.',
                'target_amount' => 240000,
                'status' => CampaignStatus::Active,
                'deadline' => now()->addDays(75),
            ],
            [
                'title' => 'Flood-Resilient School Rebuild in Khulna',
                'description' => 'Rebuild classrooms with raised foundations, safe sanitation, and clean water access for 1,200 students.',
                'target_amount' => 95000,
                'status' => CampaignStatus::Active,
                'deadline' => now()->addDays(90),
            ],
            [
                'title' => 'Scholarship Fund for First-Gen Engineers',
                'description' => 'Provide tuition, mentorship, and internship support for first-generation students entering engineering programs.',
                'target_amount' => 120000,
                'status' => CampaignStatus::Upcoming,
                'deadline' => now()->addMonths(4),
            ],
            [
                'title' => 'Mobile Clean Water Labs for Cholera Response',
                'description' => 'Deploy rapid-testing water labs and mobile filtration units to outbreak zones within 48 hours.',
                'target_amount' => 210000,
                'status' => CampaignStatus::Urgent,
                'deadline' => now()->addDays(21),
            ],
            [
                'title' => 'Coastal Mangrove Restoration Initiative',
                'description' => 'Restore 250 hectares of mangroves to protect coastal communities from storm surges and erosion.',
                'target_amount' => 160000,
                'status' => CampaignStatus::Completed,
                'deadline' => now()->subDays(30),
            ],
            [
                'title' => 'Accessible Learning Kits for Deaf Students',
                'description' => 'Distribute visual learning kits and train teachers to support 600 deaf students in rural districts.',
                'target_amount' => 80000,
                'status' => CampaignStatus::Upcoming,
                'deadline' => now()->addMonths(3),
            ],
            [
                'title' => 'Community Food Hub Cold Storage',
                'description' => 'Build cold storage and logistics capacity for farmer co-ops to cut post-harvest losses by 40%.',
                'target_amount' => 130000,
                'status' => CampaignStatus::Active,
                'deadline' => now()->addDays(60),
            ],
            [
                'title' => 'Women-Led Artisan Cooperative Expansion',
                'description' => 'Expand workshop space, tools, and e-commerce support for a women-led artisan cooperative.',
                'target_amount' => 70000,
                'status' => CampaignStatus::Completed,
                'deadline' => now()->subDays(45),
            ],
            [
                'title' => 'Rapid Wildfire Shelter Pods',
                'description' => 'Pre-position deployable shelter pods and air filtration for wildfire evacuation sites.',
                'target_amount' => 300000,
                'status' => CampaignStatus::Urgent,
                'deadline' => now()->addDays(10),
            ],
        ];

        $models = [];

        foreach ($campaigns as $index => $campaign) {
            $slug = Str::slug($campaign['title']);

            $models[] = Campaign::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $campaign['title'],
                    'description' => $campaign['description'],
                    'target_amount' => $campaign['target_amount'],
                    'collected_amount' => 0,
                    'cover_image' => $imagePaths[$index] ?? null,
                    'status' => $campaign['status'],
                    'deadline' => $campaign['deadline'],
                ]
            );
        }

        return $models;
    }

    /**
     * @return array<int, string>
     */
    private function seedCampaignImages(): array
    {
        $sourceDirectory = database_path('seeders/demo-images');
        $files = ['1.webp', '2.webp', '3.webp', '4.webp', '5.webp', '6.webp', '7.webp', '8.webp', '9.webp', '10.webp'];
        $paths = [];

        foreach ($files as $file) {
            $sourcePath = $sourceDirectory.DIRECTORY_SEPARATOR.$file;

            if (! file_exists($sourcePath)) {
                $paths[] = null;
                continue;
            }

            $targetPath = 'campaigns/'.$file;
            Storage::disk('public')->put($targetPath, file_get_contents($sourcePath));

            $paths[] = $targetPath;
        }

        return $paths;
    }

    /**
     * @param  array<int, Campaign>  $campaigns
     * @param  array<int, User>  $donors
     */
    private function seedDonations(array $campaigns, array $donors): int
    {
        $messages = [
            'Proud to be part of this mission.',
            'Wishing the team strength and success.',
            'Honored to contribute to this work.',
            'In memory of a loved one who cared deeply about this cause.',
            'Donating with gratitude for the impact you create.',
            'Let us build something lasting together.',
            'Small gift, big hope.',
            'Thank you for showing up for these communities.',
            'Rooting for you from afar.',
            'Incredible work, keep going.',
            '',
            '',
        ];

        $donationCount = 0;

        foreach ($campaigns as $campaign) {
            if ($campaign->status === CampaignStatus::Upcoming) {
                $campaign->update(['collected_amount' => 0]);

                continue;
            }

            $target = (int) $campaign->target_amount;
            $donationsToCreate = match ($campaign->status) {
                CampaignStatus::Urgent => random_int(28, 45),
                CampaignStatus::Active => random_int(20, 32),
                CampaignStatus::Completed => random_int(35, 55),
                default => 0,
            };

            $collected = 0;

            for ($i = 0; $i < $donationsToCreate; $i++) {
                $donor = $donors[array_rand($donors)];
                $amount = random_int(25, 500) * 10;
                $paymentMethod = $this->pickPaymentMethod();
                $status = $this->pickDonationStatus($paymentMethod);
                $createdAt = $this->donationCreatedAt($campaign->status);

                Donation::factory()->create([
                    'campaign_id' => $campaign->id,
                    'user_id' => $donor->id,
                    'name' => $donor->name,
                    'phone' => $donor->phone,
                    'amount' => $amount,
                    'currency_code' => 'USD',
                    'payment_method' => $paymentMethod,
                    'transaction_id' => strtoupper(Str::random(12)),
                    'message' => $messages[array_rand($messages)],
                    'is_anonymous' => random_int(1, 10) > 8,
                    'status' => $status,
                    'verified_at' => $status === DonationStatus::Verified ? $createdAt : null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                    'bank_details' => $paymentMethod === PaymentMethod::Bank
                        ? ['reference' => 'BK'.strtoupper(Str::random(6))]
                        : null,
                ]);

                if ($status === DonationStatus::Verified) {
                    $collected += $amount;
                }

                $donationCount++;
            }

            $minimumCollected = match ($campaign->status) {
                CampaignStatus::Urgent => (int) round($target * 0.75),
                CampaignStatus::Active => (int) round($target * 0.4),
                CampaignStatus::Completed => $target + random_int(2000, 10000),
                default => 0,
            };

            if ($collected < $minimumCollected) {
                $donor = $donors[array_rand($donors)];
                $gap = $minimumCollected - $collected;
                $amount = $gap + random_int(500, 2500);
                $createdAt = $this->donationCreatedAt($campaign->status);

                Donation::factory()->create([
                    'campaign_id' => $campaign->id,
                    'user_id' => $donor->id,
                    'name' => $donor->name,
                    'phone' => $donor->phone,
                    'amount' => $amount,
                    'currency_code' => 'USD',
                    'payment_method' => PaymentMethod::Stripe,
                    'transaction_id' => strtoupper(Str::random(12)),
                    'message' => $messages[array_rand($messages)],
                    'is_anonymous' => false,
                    'status' => DonationStatus::Verified,
                    'verified_at' => $createdAt,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $collected += $amount;
                $donationCount++;
            }

            $campaign->update(['collected_amount' => $collected]);
        }

        return $donationCount;
    }

    private function pickPaymentMethod(): PaymentMethod
    {
        $roll = random_int(1, 100);

        if ($roll <= 60) {
            return PaymentMethod::Stripe;
        }

        if ($roll <= 85) {
            return PaymentMethod::Paypal;
        }

        return PaymentMethod::Bank;
    }

    private function pickDonationStatus(PaymentMethod $paymentMethod): DonationStatus
    {
        if ($paymentMethod === PaymentMethod::Bank && random_int(1, 5) === 1) {
            return DonationStatus::Pending;
        }

        if (random_int(1, 55) === 1) {
            return DonationStatus::Rejected;
        }

        return DonationStatus::Verified;
    }

    private function donationCreatedAt(CampaignStatus $status): \Carbon\CarbonInterface
    {
        return match ($status) {
            CampaignStatus::Completed => now()->subDays(random_int(35, 180)),
            CampaignStatus::Urgent => now()->subDays(random_int(1, 30)),
            CampaignStatus::Active => now()->subDays(random_int(5, 120)),
            default => now()->subDays(random_int(1, 10)),
        };
    }
}
