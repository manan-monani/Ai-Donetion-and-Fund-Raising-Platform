<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonorProfile extends BaseModel
{
    /** @use HasFactory<\Database\Factories\DonorProfileFactory> */
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'city',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
