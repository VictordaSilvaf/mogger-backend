<?php

declare(strict_types=1);

namespace App\Domain\Challenge\Actions;

use App\Domain\Challenge\Events\DuelCreated;
use App\Domain\Social\Actions\ViewerIsBlocked;
use App\Enums\ChallengeStatus;
use App\Enums\ChallengeType;
use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Models\Challenge;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class CreateDuel
{
    public function __construct(
        private ViewerIsBlocked $viewerIsBlocked,
        private JoinChallenge $joinChallenge,
    ) {}

    public function __invoke(User $creator, string $opponentUserId, string $opponentAnalysisId): Challenge
    {
        if ($opponentUserId === $creator->id) {
            throw new HttpResponseException(response()->json([
                'code' => 'cannot_duel_self',
                'message' => 'You cannot duel yourself.',
            ], 422));
        }

        if (($this->viewerIsBlocked)($creator, $opponentUserId)) {
            throw new NotFoundHttpException;
        }

        $opponent = User::query()->find($opponentUserId);

        if ($opponent === null) {
            throw new NotFoundHttpException;
        }

        $analysis = VideoAnalysis::query()
            ->with('result')
            ->find($opponentAnalysisId);

        if ($analysis === null) {
            throw new NotFoundHttpException;
        }

        if ($analysis->user_id !== $opponent->id
            || $analysis->visibility !== ProfileVisibility::Public
            || $analysis->status !== VideoAnalysisStatus::Completed
            || $analysis->result === null) {
            throw new AuthorizationException;
        }

        $opponent->loadMissing('profile');
        $opponentProfile = $opponent->profile;
        $opponentName = $opponent->name;

        if ($opponentProfile !== null) {
            $displayName = $opponentProfile->display_name;
            $username = $opponentProfile->username;
            $opponentName = is_string($displayName) && $displayName !== ''
                ? $displayName
                : ($username !== '' ? $username : $opponent->name);
        }
        $targetScore = $analysis->result->score;

        $challenge = DB::transaction(function () use ($creator, $opponent, $analysis, $opponentName, $targetScore): Challenge {
            $challenge = Challenge::query()->create([
                'type' => ChallengeType::Duel,
                'status' => ChallengeStatus::Active,
                'title' => [
                    'pt-BR' => 'Duelo vs '.$opponentName,
                    'en' => 'Duel vs '.$opponentName,
                    'es' => 'Duelo vs '.$opponentName,
                ],
                'description' => [
                    'pt-BR' => 'Supere o score de '.$targetScore.' para vencer o duelo.',
                    'en' => 'Beat the score of '.$targetScore.' to win the duel.',
                    'es' => 'Supera el score de '.$targetScore.' para ganar el duelo.',
                ],
                'rules' => [
                    'target_score' => $targetScore,
                    'opponent_analysis_id' => $analysis->id,
                    'scoring' => 'beat_score',
                ],
                'reward_xp' => 75,
                'starts_at' => now(),
                'ends_at' => now()->addHours(48),
                'created_by' => $creator->id,
                'opponent_analysis_id' => $analysis->id,
                'opponent_user_id' => $opponent->id,
            ]);

            ($this->joinChallenge)($creator, $challenge);

            return $challenge;
        });

        DuelCreated::dispatch($challenge, $creator, $opponent);

        return $challenge;
    }
}
