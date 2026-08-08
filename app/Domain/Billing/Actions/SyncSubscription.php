<?php

declare(strict_types=1);

namespace App\Domain\Billing\Actions;

use App\Enums\SubscriptionTier;
use App\Models\Profile;
use Carbon\CarbonInterface;

final class SyncSubscription
{
    public function __invoke(
        Profile $profile,
        SubscriptionTier $tier,
        ?CarbonInterface $expiresAt = null,
        ?string $revenuecatAppUserId = null,
    ): Profile {
        $attributes = [
            'subscription_tier' => $tier,
            'subscription_expires_at' => $expiresAt,
        ];

        if ($revenuecatAppUserId !== null && $revenuecatAppUserId !== '') {
            $attributes['revenuecat_app_user_id'] = $revenuecatAppUserId;
        }

        $profile->update($attributes);

        return $profile->refresh();
    }
}
