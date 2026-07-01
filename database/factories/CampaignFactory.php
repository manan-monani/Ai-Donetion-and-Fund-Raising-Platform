<?php

namespace Database\Factories;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Campaign>
 */
class CampaignFactory extends Factory
{
    protected $model = Campaign::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'description' => fake()->paragraphs(3, true),
            'target_amount' => fake()->numberBetween(10000, 500000),
            'collected_amount' => 0,
            'status' => CampaignStatus::Active,
            'deadline' => fake()->optional()->dateTimeBetween('+2 weeks', '+6 months')?->format('Y-m-d'),
        ];
    }

    public function urgent(): static
    {
        return $this->state(fn () => [
            'status' => CampaignStatus::Urgent,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn () => [
            'status' => CampaignStatus::Active,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => CampaignStatus::Completed,
        ]);
    }

    public function upcoming(): static
    {
        return $this->state(fn () => [
            'status' => CampaignStatus::Upcoming,
        ]);
    }
}
