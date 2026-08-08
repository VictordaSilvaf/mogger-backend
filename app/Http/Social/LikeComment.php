<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\LikeComment as LikeCommentAction;
use App\Models\PostComment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class LikeComment
{
    public function __invoke(Request $request, PostComment $comment, LikeCommentAction $likeComment): JsonResponse
    {
        Gate::authorize('view', $comment);

        /** @var User $user */
        $user = $request->user();

        $likeComment($user, $comment);

        return response()->json([
            'data' => [
                'liked' => true,
                'like_count' => $comment->refresh()->like_count,
            ],
        ]);
    }
}
