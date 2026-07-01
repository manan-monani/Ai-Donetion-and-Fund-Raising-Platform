<?php

namespace Database\Factories;

use App\Enums\DonationStatus;
use App\Enums\PaymentMethod;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Donation>
 */
class DonationFactory extends Factory
{
    protected $model = Donation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $paymentMethod = fake()->randomElement(PaymentMethod::cases());

        return [
            'campaign_id' => Campaign::factory(),
            'name' => fake()->name(),
            'phone' => fake()->optional()->phoneNumber(),
            'amount' => fake()->numberBetween(500, 20000),
            'currency_code' => 'USD',
            'payment_method' => $paymentMethod,
            'transaction_id' => strtoupper(Str::random(10)),
            'message' => fake()->optional()->sentence(),
            'is_anonymous' => fake()->boolean(20),
            'status' => DonationStatus::Pending,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn () => [
            'status' => DonationStatus::Verified,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => DonationStatus::Rejected,
        ]);
    }
}
