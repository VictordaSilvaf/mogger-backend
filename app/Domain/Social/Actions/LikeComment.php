<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Domain\Social\Events\CommentLiked;
use App\Models\CommentLike;
use App\Models\PostComment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class LikeComment
{
    public function __invoke(User $user, PostComment $comment): CommentLike
    {
        return DB::transaction(function () use ($user, $comment): CommentLike {
            $like = CommentLike::query()->firstOrCreate([
                'comment_id' => $comment->id,
                'user_id' => $user->id,
            ]);

            if ($like->wasRecentlyCreated) {
                PostComment::query()->whereKey($comment->id)->increment('like_count');
                CommentLiked::dispatch($user, $comment);
            }

            return $like;
        });
    }
}
