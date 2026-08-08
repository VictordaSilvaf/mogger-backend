<?php

declare(strict_types=1);

namespace App\Enums;

enum ChallengeType: string
{
    case Weekly = 'weekly';
    case Monthly = 'monthly';
    case Seasonal = 'seasonal';
    case Duel = 'duel';
    case Community = 'community';
    case TierHunt = 'tier_hunt';
    case Streak = 'streak';
}
