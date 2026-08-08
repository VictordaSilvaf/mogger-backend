<?php

declare(strict_types=1);

namespace App\Http\Me;

use App\Domain\Analysis\Actions\UpsertPushToken;
use App\Http\Requests\UpsertPushTokenRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

final class StorePushToken
{
    public function __invoke(UpsertPushTokenRequest $request, UpsertPushToken $upsertPushToken): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        /** @var array{token: string, platform: string} $data */
        $data = $request->validated();

        $token = $upsertPushToken($user, $data);

        return response()->json([
            'data' => [
                'id' => $token->id,
                'token' => $token->token,
                'platform' => $token->platform->value,
            ],
        ]);
    }
}
