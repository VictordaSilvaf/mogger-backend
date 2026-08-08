<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Actions;

use App\Enums\SubscriptionTier;
use App\Models\Profile;

final class ResolveEffectiveSubscriptionTier
{
    public function __invoke(Profile $profile): SubscriptionTier
    {
        if ($profile->subscription_tier === SubscriptionTier::Free) {
            return SubscriptionTier::Free;
        }

        if ($profile->subscription_expires_at !== null && $profile->subscription_expires_at->lte(now())) {
            return SubscriptionTier::Free;
        }

        return $profile->subscription_tier;
    }
}
