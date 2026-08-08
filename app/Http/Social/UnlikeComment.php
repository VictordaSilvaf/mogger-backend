<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\UnlikeComment as UnlikeCommentAction;
use App\Models\PostComment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class UnlikeComment
{
    public function __invoke(Request $request, PostComment $comment, UnlikeCommentAction $unlikeComment): JsonResponse
    {
        Gate::authorize('view', $comment);

        /** @var User $user */
        $user = $request->user();

        $unlikeComment($user, $comment);

        return response()->json([
            'data' => [
                'liked' => false,
                'like_count' => $comment->refresh()->like_count,
            ],
        ]);
    }
}
