<?php

declare(strict_types=1);

namespace App\Domain\Billing\Actions;

use App\Domain\Billing\Events\SubscriptionChanged;
use App\Enums\SubscriptionTier;
use App\Models\Profile;
use App\Models\User;
use Carbon\CarbonImmutable;

final class HandleRevenueCatWebhook
{
    public function __construct(
        private MapRevenueCatEntitlements $mapRevenueCatEntitlements,
        private SyncSubscription $syncSubscription,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function __invoke(array $payload): ?Profile
    {
        $rawEvent = $payload['event'] ?? null;

        if (! is_array($rawEvent)) {
            return null;
        }

        $event = [];

        foreach ($rawEvent as $key => $value) {
            if (! is_string($key)) {
                continue;
            }

            $event[$key] = $value;
        }

        $user = $this->resolveUser($event);

        if ($user === null) {
            return null;
        }

        $profile = $user->profile;

        if ($profile === null) {
            return null;
        }

        $type = is_string($event['type'] ?? null) ? $event['type'] : '';
        $entitlementIds = $this->entitlementIds($event);
        $tier = $type === 'EXPIRATION' || $entitlementIds === []
            ? SubscriptionTier::Free
            : ($this->mapRevenueCatEntitlements)($entitlementIds);

        $expiresAt = $this->expirationAt($event);
        $appUserId = is_string($event['app_user_id'] ?? null) ? $event['app_user_id'] : null;

        $profile = ($this->syncSubscription)($profile, $tier, $expiresAt, $appUserId);

        SubscriptionChanged::dispatch($profile, $tier);

        return $profile;
    }

    /**
     * @param  array<string, mixed>  $event
     */
    public function resolveUser(array $event): ?User
    {
        $candidates = [];

        if (is_string($event['app_user_id'] ?? null) && $event['app_user_id'] !== '') {
            $candidates[] = $event['app_user_id'];
        }

        $aliases = $event['aliases'] ?? [];

        if (is_array($aliases)) {
            foreach ($aliases as $alias) {
                if (is_string($alias) && $alias !== '') {
                    $candidates[] = $alias;
                }
            }
        }

        foreach (array_values(array_unique($candidates)) as $candidate) {
            $user = User::query()->find($candidate);

            if ($user !== null) {
                return $user;
            }

            $profile = Profile::query()
                ->where('revenuecat_app_user_id', $candidate)
                ->first();

            if ($profile !== null) {
                return $profile->user;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $event
     * @return list<string>
     */
    public function entitlementIds(array $event): array
    {
        $ids = [];

        if (isset($event['entitlement_ids']) && is_array($event['entitlement_ids'])) {
            foreach ($event['entitlement_ids'] as $id) {
                if (is_string($id) && $id !== '') {
                    $ids[] = $id;
                }
            }
        }

        if (isset($event['entitlements']) && is_array($event['entitlements'])) {
            foreach (array_keys($event['entitlements']) as $id) {
                if (is_string($id) && $id !== '') {
                    $ids[] = $id;
                }
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * @param  array<string, mixed>  $event
     */
    public function expirationAt(array $event): ?CarbonImmutable
    {
        $milliseconds = $event['expiration_at_ms'] ?? null;

        if (! is_numeric($milliseconds)) {
            return null;
        }

        return CarbonImmutable::createFromTimestampMs((int) $milliseconds);
    }
}
