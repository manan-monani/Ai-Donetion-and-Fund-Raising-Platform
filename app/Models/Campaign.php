<?php

namespace App\Models;

use App\Enums\CampaignStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends BaseModel
{
    /** @use \Illuminate\Database\Eloquent\Factories\HasFactory<\Database\Factories\CampaignFactory> */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'target_amount',
        'collected_amount',
        'cover_image',
        'images',
        'video_url',
        'status',
        'deadline',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'collected_amount' => 'decimal:2',
            'status' => CampaignStatus::class,
            'deadline' => 'date',
            'images' => 'array',
        ];
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(CampaignUpdate::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereIn('status', [CampaignStatus::Urgent, CampaignStatus::Active, CampaignStatus::Upcoming, CampaignStatus::Completed]);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [CampaignStatus::Urgent, CampaignStatus::Active]);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', CampaignStatus::Upcoming);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', CampaignStatus::Completed);
    }
}
