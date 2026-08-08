<?php

declare(strict_types=1);

namespace App\Domain\Health\Http;

use Illuminate\Http\JsonResponse;

final class Health
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'ok' => true,
        ]);
    }
}
