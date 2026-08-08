<?php

declare(strict_types=1);

namespace App\Http\Challenge;

use App\Domain\Challenge\Actions\ShowChallenge;
use App\Domain\Challenge\Actions\ViewerCanSeeChallenge;
use App\Http\Resources\ChallengeResource;
use App\Models\Challenge;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class Show
{
    public function __invoke(
        Request $request,
        Challenge $challenge,
        ViewerCanSeeChallenge $viewerCanSeeChallenge,
        ShowChallenge $showChallenge,
    ): JsonResponse {
        /** @var User $viewer */
        $viewer = $request->user();

        if (! $viewerCanSeeChallenge($viewer, $challenge)) {
            throw new NotFoundHttpException;
        }

        return response()->json([
            'data' => [
                ...ChallengeResource::make($challenge)->resolve($request),
                ...$showChallenge($challenge, $viewer),
            ],
        ]);
    }
}
