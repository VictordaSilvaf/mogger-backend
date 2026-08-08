<?php

declare(strict_types=1);

namespace App\Http\Me;

use App\Domain\Analysis\Actions\CountAnalysisQuota;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class Quota
{
    public function __invoke(Request $request, CountAnalysisQuota $countAnalysisQuota): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $profile = $user->profile;

        if ($profile === null) {
            throw new NotFoundHttpException;
        }

        $quota = $countAnalysisQuota($profile);

        return response()->json([
            'tier' => $quota['tier']->value,
            'dailyUsed' => $quota['daily_used'],
            'monthlyUsed' => $quota['monthly_used'],
            'dailyLimit' => $quota['daily_limit'],
            'monthlyLimit' => $quota['monthly_limit'],
            'dailyRemaining' => $quota['daily_remaining'],
            'monthlyRemaining' => $quota['monthly_remaining'],
            'priority' => $quota['priority'],
        ]);
    }
}
