<?php

declare(strict_types=1);

namespace App\Http\Me;

use App\Domain\Social\Actions\MarkNotificationsRead as MarkNotificationsReadAction;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class MarkNotificationsRead
{
    public function __invoke(Request $request, MarkNotificationsReadAction $markNotificationsRead): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $updated = $markNotificationsRead($user);

        return response()->json([
            'data' => [
                'updated' => $updated,
            ],
        ]);
    }
}
