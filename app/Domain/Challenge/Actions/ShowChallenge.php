<?php

declare(strict_types=1);

namespace App\Domain\Challenge\Actions;

use App\Enums\VideoAnalysisStatus;
use App\Models\Challenge;
use App\Models\ChallengeEntry;
use App\Models\User;
use App\Models\VideoAnalysis;

final class ShowChallenge
{
    /**
     * @return array{
     *     my_participation: bool,
     *     my_entry: array{id: string, analysis_id: string, score: int, tier_id: string|null}|null,
     *     has_submission: bool
     * }
     */
    public function __invoke(Challenge $challenge, User $viewer): array
    {
        $entry = ChallengeEntry::query()
            ->where('challenge_id', $challenge->id)
            ->where('user_id', $viewer->id)
            ->first();

        $hasQueuedOrCompletedAnalysis = VideoAnalysis::query()
            ->where('challenge_id', $challenge->id)
            ->where('user_id', $viewer->id)
            ->whereIn('status', [
                VideoAnalysisStatus::Queued,
                VideoAnalysisStatus::Processing,
                VideoAnalysisStatus::Completed,
            ])
            ->exists();

        return [
            'my_participation' => $challenge->participants()
                ->where('user_id', $viewer->id)
                ->exists(),
            'my_entry' => $entry === null ? null : [
                'id' => $entry->id,
                'analysis_id' => $entry->analysis_id,
                'score' => $entry->score,
                'tier_id' => $entry->tier_id?->value,
            ],
            'has_submission' => $entry !== null || $hasQueuedOrCompletedAnalysis,
        ];
    }
}
