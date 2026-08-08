<?php

declare(strict_types=1);

namespace App\Http\Duel;

use App\Domain\Challenge\Actions\CreateDuel;
use App\Http\Requests\StoreDuelRequest;
use App\Http\Resources\ChallengeResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

final class Store
{
    public function __invoke(StoreDuelRequest $request, CreateDuel $createDuel): JsonResponse
    {
        /** @var User $creator */
        $creator = $request->user();

        /** @var array{opponent_user_id: string, opponent_analysis_id: string} $data */
        $data = $request->validated();

        $challenge = $createDuel($creator, $data['opponent_user_id'], $data['opponent_analysis_id']);

        return response()->json([
            'data' => ChallengeResource::make($challenge)->resolve($request),
        ], 201);
    }
}
