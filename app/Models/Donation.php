<?php

namespace App\Models;

use App\Enums\DonationStatus;
use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends BaseModel
{
    /** @use \Illuminate\Database\Eloquent\Factories\HasFactory<\Database\Factories\DonationFactory> */
    protected $fillable = [
        'campaign_id',
        'user_id',
        'name',
        'phone',
        'amount',
        'currency_code',
        'payment_method',
        'transaction_id',
        'screenshot_path',
        'message',
        'is_anonymous',
        'status',
        'verified_at',
        'bank_details',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'is_anonymous' => 'boolean',
            'status' => DonationStatus::class,
            'verified_at' => 'datetime',
            'bank_details' => 'array',
        ];
    }

    protected function paymentMethod(): Attribute
    {
        return Attribute::get(function ($value) {
            if ($value === null) {
                return null;
            }

            if (in_array($value, ['bkash', 'nagad'], true)) {
                return PaymentMethod::Bank;
            }

            return PaymentMethod::tryFrom($value) ?? PaymentMethod::Bank;
        })->set(function ($value) {
            if ($value instanceof PaymentMethod) {
                return $value->value;
            }

            return $value;
        });
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
