<?php

declare(strict_types=1);

namespace App\Http\Challenge;

use App\Domain\Challenge\Actions\JoinChallenge;
use App\Domain\Challenge\Actions\ViewerCanSeeChallenge;
use App\Models\Challenge;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class Join
{
    public function __invoke(
        Request $request,
        Challenge $challenge,
        ViewerCanSeeChallenge $viewerCanSeeChallenge,
        JoinChallenge $joinChallenge,
    ): JsonResponse {
        /** @var User $viewer */
        $viewer = $request->user();

        if (! $viewerCanSeeChallenge($viewer, $challenge)) {
            throw new NotFoundHttpException;
        }

        $participant = $joinChallenge($viewer, $challenge);

        return response()->json([
            'data' => [
                'challenge_id' => $participant->challenge_id,
                'user_id' => $participant->user_id,
                'joined_at' => $participant->joined_at,
            ],
        ], 201);
    }
}
