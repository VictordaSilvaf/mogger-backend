<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\AddComment;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\PostCommentResource;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

final class StoreComment
{
    public function __invoke(StoreCommentRequest $request, VideoAnalysis $post, AddComment $addComment): JsonResponse
    {
        Gate::authorize('view', $post);

        /** @var User $user */
        $user = $request->user();

        /** @var array{body: string, parent_id?: string|null} $data */
        $data = $request->validated();

        $comment = $addComment($user, $post, $data)->load('user.profile');
        $comment->setAttribute('liked_by_me', false);

        return PostCommentResource::make($comment)
            ->response()
            ->setStatusCode(201);
    }
}
