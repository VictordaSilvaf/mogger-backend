<?php

declare(strict_types=1);

namespace App\Domain\Challenge\Actions;

use App\Enums\ChallengeStatus;
use App\Models\Challenge;
use App\Models\ChallengeParticipant;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;

final class JoinChallenge
{
    public function __invoke(User $user, Challenge $challenge): ChallengeParticipant
    {
        if ($challenge->status !== ChallengeStatus::Active) {
            throw new HttpResponseException(response()->json([
                'code' => 'challenge_not_active',
                'message' => 'This challenge is not active.',
            ], 422));
        }

        return ChallengeParticipant::query()->firstOrCreate(
            [
                'challenge_id' => $challenge->id,
                'user_id' => $user->id,
            ],
            [
                'joined_at' => now(),
            ],
        );
    }
}
