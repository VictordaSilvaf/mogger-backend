<?php

declare(strict_types=1);

namespace App\Domain\Billing\Actions;

use App\Enums\SubscriptionTier;

final class MapRevenueCatEntitlements
{
    /**
     * @param  list<string>  $entitlementIds
     */
    public function __invoke(array $entitlementIds): SubscriptionTier
    {
        $normalized = array_map(
            static fn (string $id): string => mb_strtolower($id),
            $entitlementIds,
        );

        if ($this->matchesTier('divino', $normalized)) {
            return SubscriptionTier::Divino;
        }

        if ($this->matchesTier('lendario', $normalized) || $this->matchesLegacyPro($normalized)) {
            return SubscriptionTier::Lendario;
        }

        if ($this->matchesTier('ascendente', $normalized)) {
            return SubscriptionTier::Ascendente;
        }

        return SubscriptionTier::Free;
    }

    /**
     * @param  list<string>  $normalized
     */
    public function matchesTier(string $tier, array $normalized): bool
    {
        $aliases = config('mogger.revenuecat.entitlement_aliases.'.$tier, []);

        if (! is_array($aliases)) {
            return false;
        }

        foreach ($aliases as $alias) {
            if (! is_string($alias)) {
                continue;
            }

            if (in_array(mb_strtolower($alias), $normalized, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<string>  $normalized
     */
    public function matchesLegacyPro(array $normalized): bool
    {
        $legacy = config('mogger.revenuecat.legacy_pro_entitlement');

        if (! is_string($legacy) || $legacy === '') {
            return false;
        }

        return in_array(mb_strtolower($legacy), $normalized, true);
    }
}
