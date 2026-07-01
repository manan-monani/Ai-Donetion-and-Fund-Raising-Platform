<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignUpdate extends BaseModel
{
    /** @use \Illuminate\Database\Eloquent\Factories\HasFactory<\Database\Factories\CampaignUpdateFactory> */
    protected $fillable = [
        'campaign_id',
        'title',
        'content',
        'images',
        'video_url',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
