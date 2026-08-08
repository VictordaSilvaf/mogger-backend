<?php

declare(strict_types=1);

namespace App\Http\Webhooks;

use App\Domain\Billing\Actions\HandleRevenueCatWebhook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

final class RevenueCat
{
    public function __invoke(Request $request, HandleRevenueCatWebhook $handleRevenueCatWebhook): JsonResponse
    {
        $expected = config('mogger.revenuecat.webhook_secret');
        $expected = is_string($expected) ? $expected : '';
        $token = $request->bearerToken();

        if ($expected === '' || $token === null || ! hash_equals($expected, $token)) {
            throw new UnauthorizedHttpException('Bearer');
        }

        /** @var array<string, mixed> $payload */
        $payload = $request->all();

        $handleRevenueCatWebhook($payload);

        return response()->json([
            'ok' => true,
        ]);
    }
}
