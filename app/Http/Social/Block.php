<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\BlockUser;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class Block
{
    public function __invoke(Request $request, User $user, BlockUser $blockUser): JsonResponse
    {
        /** @var User $blocker */
        $blocker = $request->user();

        $blockUser($blocker, $user);

        return response()->json([
            'data' => [
                'blocked_id' => $user->id,
            ],
        ], 201);
    }
}
