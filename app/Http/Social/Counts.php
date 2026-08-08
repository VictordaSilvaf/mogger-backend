<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\CountSocialProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class Counts
{
    public function __invoke(Request $request, User $user, CountSocialProfile $countSocialProfile): JsonResponse
    {
        /** @var User $viewer */
        $viewer = $request->user();

        return response()->json([
            'data' => $countSocialProfile($viewer, $user),
        ]);
    }
}
