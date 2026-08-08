<?php

declare(strict_types=1);

namespace App\Domain\Challenge\Actions;

use App\Domain\Challenge\Events\DuelEnded;
use App\Enums\AuraTier;
use App\Enums\ChallengeStatus;
use App\Enums\ChallengeType;
use App\Models\Challenge;
use App\Models\ChallengeEntry;
use App\Models\ChallengeParticipant;
use App\Models\User;
use App\Models\VideoAnalysis;

final class RecordChallengeEntry
{
    /**
     * @param  array{tier: AuraTier, score: int}  $result
     */
    public function __invoke(VideoAnalysis $analysis, array $result): void
    {
        if ($analysis->challenge_id === null) {
            return;
        }

        $challenge = Challenge::query()->find($analysis->challenge_id);

        if ($challenge === null) {
            return;
        }

        ChallengeParticipant::query()->firstOrCreate(
            [
                'challenge_id' => $challenge->id,
                'user_id' => $analysis->user_id,
            ],
            [
                'joined_at' => now(),
            ],
        );

        $entry = ChallengeEntry::query()->firstOrNew([
            'challenge_id' => $challenge->id,
            'user_id' => $analysis->user_id,
        ]);

        if ($entry->exists && $entry->score >= $result['score']) {
            return;
        }

        $entry->fill([
            'analysis_id' => $analysis->id,
            'score' => $result['score'],
            'tier_id' => $result['tier'],
        ]);
        $entry->save();

        $this->maybeEndDuel($challenge, $analysis, $result['score']);
    }

    public function maybeEndDuel(Challenge $challenge, VideoAnalysis $analysis, int $score): void
    {
        if ($challenge->type !== ChallengeType::Duel || $challenge->status !== ChallengeStatus::Active) {
            return;
        }

        $targetScore = $challenge->rules['target_score'] ?? null;
        $targetScore = is_numeric($targetScore) ? (int) $targetScore : null;

        if ($targetScore === null || $score <= $targetScore) {
            return;
        }

        $opponentId = $challenge->opponent_user_id;

        if ($opponentId === null) {
            return;
        }

        $winner = User::query()->find($analysis->user_id);
        $opponent = User::query()->find($opponentId);

        if ($winner === null || $opponent === null) {
            return;
        }

        $challenge->update([
            'status' => ChallengeStatus::Ended,
        ]);

        DuelEnded::dispatch($challenge->refresh(), $winner, $opponent);
    }
}
