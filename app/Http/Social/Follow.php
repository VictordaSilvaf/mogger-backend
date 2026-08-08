<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\FollowUser;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class Follow
{
    public function __invoke(Request $request, User $user, FollowUser $followUser): JsonResponse
    {
        /** @var User $follower */
        $follower = $request->user();

        $followUser($follower, $user);

        return response()->json([
            'data' => [
                'following_id' => $user->id,
            ],
        ], 201);
    }
}
