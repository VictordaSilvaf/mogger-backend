<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\LikePost as LikePostAction;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class LikePost
{
    public function __invoke(Request $request, VideoAnalysis $post, LikePostAction $likePost): JsonResponse
    {
        Gate::authorize('view', $post);

        /** @var User $user */
        $user = $request->user();

        $likePost($user, $post);

        return response()->json([
            'data' => [
                'liked' => true,
                'like_count' => $post->refresh()->like_count,
            ],
        ]);
    }
}
