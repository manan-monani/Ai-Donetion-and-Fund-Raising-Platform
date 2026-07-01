<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Bank = 'bank';
    case Stripe = 'stripe';
    case Paypal = 'paypal';
}
