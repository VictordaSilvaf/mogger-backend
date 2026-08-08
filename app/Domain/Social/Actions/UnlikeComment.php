<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Models\CommentLike;
use App\Models\PostComment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class UnlikeComment
{
    public function __invoke(User $user, PostComment $comment): void
    {
        DB::transaction(function () use ($user, $comment): void {
            $deleted = CommentLike::query()
                ->where('comment_id', $comment->id)
                ->where('user_id', $user->id)
                ->delete();

            if ($deleted > 0) {
                PostComment::query()
                    ->whereKey($comment->id)
                    ->where('like_count', '>', 0)
                    ->decrement('like_count');
            }
        });
    }
}
