<?php

declare(strict_types=1);

namespace App\Domain\Billing\Events;

use App\Enums\SubscriptionTier;
use App\Models\Profile;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class SubscriptionChanged implements ShouldDispatchAfterCommit
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public Profile $profile, public SubscriptionTier $tier) {}
}
