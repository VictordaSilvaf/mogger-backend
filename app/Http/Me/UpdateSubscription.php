<?php

declare(strict_types=1);

namespace App\Http\Me;

use App\Domain\Billing\Actions\SyncSubscription;
use App\Enums\SubscriptionTier;
use App\Http\Requests\UpdateSubscriptionRequest;
use App\Http\Resources\ProfileResource;
use App\Models\User;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class UpdateSubscription
{
    public function __invoke(
        UpdateSubscriptionRequest $request,
        SyncSubscription $syncSubscription,
    ): ProfileResource {
        /** @var User $user */
        $user = $request->user();
        $profile = $user->profile;

        if ($profile === null) {
            throw new NotFoundHttpException;
        }

        /** @var array{subscription_tier: string, subscription_expires_at?: string|null, revenuecat_app_user_id?: string|null} $data */
        $data = $request->validated();

        $expiresAt = array_key_exists('subscription_expires_at', $data) && is_string($data['subscription_expires_at'])
            ? Carbon::parse($data['subscription_expires_at'])
            : null;

        $revenuecatAppUserId = array_key_exists('revenuecat_app_user_id', $data)
            ? $data['revenuecat_app_user_id']
            : null;

        $profile = $syncSubscription(
            $profile,
            SubscriptionTier::from($data['subscription_tier']),
            $expiresAt,
            is_string($revenuecatAppUserId) ? $revenuecatAppUserId : null,
        );

        return ProfileResource::make($profile);
    }
}
