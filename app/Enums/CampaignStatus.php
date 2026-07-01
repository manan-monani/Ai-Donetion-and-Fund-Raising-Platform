<?php

namespace App\Enums;

enum CampaignStatus: string
{
    case Urgent = 'urgent';
    case Active = 'active';
    case Upcoming = 'upcoming';
    case Completed = 'completed';
}
