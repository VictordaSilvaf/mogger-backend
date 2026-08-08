<?php

declare(strict_types=1);

namespace App\Http\Challenge;

use App\Domain\Challenge\Actions\ListChallenges;
use App\Http\Resources\ChallengeResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class Index
{
    public function __invoke(Request $request, ListChallenges $listChallenges): AnonymousResourceCollection
    {
        /** @var User $viewer */
        $viewer = $request->user();

        return ChallengeResource::collection($listChallenges($viewer));
    }
}
