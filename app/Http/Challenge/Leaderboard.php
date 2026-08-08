<?php

declare(strict_types=1);

namespace App\Http\Challenge;

use App\Domain\Challenge\Actions\BuildLeaderboard;
use App\Domain\Challenge\Actions\ViewerCanSeeChallenge;
use App\Http\Requests\IndexLeaderboardRequest;
use App\Http\Resources\LeaderboardEntryResource;
use App\Models\Challenge;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class Leaderboard
{
    public function __invoke(
        IndexLeaderboardRequest $request,
        Challenge $challenge,
        ViewerCanSeeChallenge $viewerCanSeeChallenge,
        BuildLeaderboard $buildLeaderboard,
    ): AnonymousResourceCollection {
        /** @var User $viewer */
        $viewer = $request->user();

        if (! $viewerCanSeeChallenge($viewer, $challenge)) {
            throw new NotFoundHttpException;
        }

        $entries = $buildLeaderboard($challenge, $request->integer('limit', 20));

        $rank = 1;

        foreach ($entries as $entry) {
            $entry->setAttribute('rank', $rank);
            $rank++;
        }

        return LeaderboardEntryResource::collection($entries);
    }
}
