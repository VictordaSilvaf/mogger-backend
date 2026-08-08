<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Http\Requests\IndexCommentsRequest;
use App\Http\Resources\PostCommentResource;
use App\Models\CommentLike;
use App\Models\PostComment;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

final class IndexComments
{
    public function __invoke(IndexCommentsRequest $request, VideoAnalysis $post): AnonymousResourceCollection
    {
        Gate::authorize('view', $post);

        /** @var User $viewer */
        $viewer = $request->user();

        $comments = PostComment::query()
            ->where('analysis_id', $post->id)
            ->with('user.profile')
            ->orderBy('created_at')
            ->cursorPaginate($request->integer('limit', 30));

        $commentIds = [];

        foreach ($comments->items() as $comment) {
            $commentIds[] = $comment->id;
        }

        $likedIds = [];

        foreach (CommentLike::query()
            ->where('user_id', $viewer->id)
            ->whereIn('comment_id', $commentIds)
            ->pluck('comment_id') as $commentId) {
            if (is_string($commentId)) {
                $likedIds[] = $commentId;
            }
        }

        foreach ($comments->items() as $comment) {
            $comment->setAttribute('liked_by_me', in_array($comment->id, $likedIds, true));
        }

        return PostCommentResource::collection($comments);
    }
}
