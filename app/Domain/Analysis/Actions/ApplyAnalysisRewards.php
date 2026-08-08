<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Actions;

use App\Domain\Challenge\Actions\RecordChallengeEntry;
use App\Enums\AuraTier;
use App\Enums\ProfileVisibility;
use App\Models\Profile;
use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\DB;

final class ApplyAnalysisRewards
{
    public function __construct(private RecordChallengeEntry $recordChallengeEntry) {}

    /**
     * @param  array{tier: AuraTier, score: int}  $result
     */
    public function __invoke(VideoAnalysis $analysis, array $result): void
    {
        DB::transaction(function () use ($analysis, $result): void {
            $profile = Profile::query()
                ->where('user_id', $analysis->user_id)
                ->lockForUpdate()
                ->first();

            if ($profile === null) {
                return;
            }

            $bonusXp = 25 + (int) round($result['score'] / 20);

            if ($analysis->visibility === ProfileVisibility::Public) {
                $bonusXp += 15;
            }

            if ($analysis->challenge_id !== null) {
                $bonusXp += 20;
            }

            $xp = $profile->xp + $bonusXp;
            $bestTier = $profile->best_tier_id;

            if ($bestTier === null || $result['tier']->rank() > $bestTier->rank()) {
                $bestTier = $result['tier'];
            }

            $profile->update([
                'xp' => $xp,
                'level' => (int) floor(sqrt(max(0, $xp) / 100)) + 1,
                'total_aura' => $profile->total_aura + $result['score'],
                'measurements' => $profile->measurements + 1,
                'best_tier_id' => $bestTier,
                'streak_days' => $this->nextStreak($profile),
                'last_measure_date' => now('UTC')->toDateString(),
            ]);

            ($this->recordChallengeEntry)($analysis, $result);
        });
    }

    public function nextStreak(Profile $profile): int
    {
        $today = now('UTC')->toDateString();
        $lastMeasureDate = $profile->last_measure_date?->toDateString();

        if ($lastMeasureDate === null) {
            return 1;
        }

        if ($lastMeasureDate === $today) {
            return max(1, $profile->streak_days);
        }

        if ($lastMeasureDate === now('UTC')->subDay()->toDateString()) {
            return $profile->streak_days + 1;
        }

        return 1;
    }
}
