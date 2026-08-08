<?php

declare(strict_types=1);

namespace App\Http\Me;

use App\Domain\Analysis\Actions\DeletePushToken as DeletePushTokenAction;
use App\Http\Requests\UpsertPushTokenRequest;
use App\Models\User;
use Illuminate\Http\Response;

final class DeletePushToken
{
    public function __invoke(UpsertPushTokenRequest $request, DeletePushTokenAction $deletePushToken): Response
    {
        /** @var User $user */
        $user = $request->user();

        /** @var array{token: string, platform: string} $data */
        $data = $request->validated();

        $deletePushToken($user, $data);

        return response()->noContent();
    }
}
