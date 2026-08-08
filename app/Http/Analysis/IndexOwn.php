<?php

declare(strict_types=1);

namespace App\Http\Analysis;

use App\Http\Requests\IndexOwnAnalysesRequest;
use App\Http\Resources\VideoAnalysisResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class IndexOwn
{
    public function __invoke(IndexOwnAnalysesRequest $request): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = $request->user();

        return VideoAnalysisResource::collection(
            $user->analyses()
                ->with('result')
                ->latest()
                ->cursorPaginate($request->integer('limit', 20)),
        );
    }
}
