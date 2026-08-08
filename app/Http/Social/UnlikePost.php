<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\UnlikePost as UnlikePostAction;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class UnlikePost
{
    public function __invoke(Request $request, VideoAnalysis $post, UnlikePostAction $unlikePost): JsonResponse
    {
        Gate::authorize('view', $post);

        /** @var User $user */
        $user = $request->user();

        $unlikePost($user, $post);

        return response()->json([
            'data' => [
                'liked' => false,
                'like_count' => $post->refresh()->like_count,
            ],
        ]);
    }
}
