<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Actions;

use App\Enums\SubscriptionTier;
use App\Enums\VideoAnalysisStatus;
use App\Models\Profile;
use App\Models\VideoAnalysis;
use RuntimeException;

final class CountAnalysisQuota
{
    public function __construct(private ResolveEffectiveSubscriptionTier $resolveEffectiveSubscriptionTier) {}

    /**
     * @return array{
     *     tier: SubscriptionTier,
     *     daily_used: int,
     *     monthly_used: int,
     *     daily_limit: int,
     *     monthly_limit: int,
     *     daily_remaining: int,
     *     monthly_remaining: int,
     *     priority: int,
     *     exceeded: bool
     * }
     */
    public function __invoke(Profile $profile): array
    {
        $tier = ($this->resolveEffectiveSubscriptionTier)($profile);
        $limits = $this->limitsFor($tier);
        $now = now('UTC');

        $base = VideoAnalysis::query()
            ->where('user_id', $profile->user_id)
            ->whereNotIn('status', [
                VideoAnalysisStatus::PendingUpload,
                VideoAnalysisStatus::Failed,
            ]);

        $dailyUsed = (clone $base)->where('created_at', '>=', $now->copy()->startOfDay())->count();
        $monthlyUsed = (clone $base)->where('created_at', '>=', $now->copy()->startOfMonth())->count();

        return [
            'tier' => $tier,
            'daily_used' => $dailyUsed,
            'monthly_used' => $monthlyUsed,
            'daily_limit' => $limits['daily'],
            'monthly_limit' => $limits['monthly'],
            'daily_remaining' => max(0, $limits['daily'] - $dailyUsed),
            'monthly_remaining' => max(0, $limits['monthly'] - $monthlyUsed),
            'priority' => $limits['priority'],
            'exceeded' => $dailyUsed >= $limits['daily'] || $monthlyUsed >= $limits['monthly'],
        ];
    }

    /**
     * @return array{daily: int, monthly: int, priority: int}
     */
    public function limitsFor(SubscriptionTier $tier): array
    {
        $limits = config('mogger.quota.'.$tier->value);

        if (
            ! is_array($limits)
            || ! isset($limits['daily'], $limits['monthly'], $limits['priority'])
            || ! is_int($limits['daily'])
            || ! is_int($limits['monthly'])
            || ! is_int($limits['priority'])
        ) {
            throw new RuntimeException('Invalid quota configuration.');
        }

        return [
            'daily' => $limits['daily'],
            'monthly' => $limits['monthly'],
            'priority' => $limits['priority'],
        ];
    }
}
