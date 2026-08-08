<?php

declare(strict_types=1);

namespace App\Http\Analysis;

use App\Domain\Analysis\Actions\SignVideoUrls as SignVideoUrlsAction;
use App\Http\Requests\SignVideoUrlsRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

final class SignVideoUrls
{
    public function __invoke(SignVideoUrlsRequest $request, SignVideoUrlsAction $signVideoUrls): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        /** @var array{analysis_ids: list<string>} $data */
        $data = $request->validated();

        return response()->json([
            'urls' => $signVideoUrls($user, $data['analysis_ids']),
        ]);
    }
}
