<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Models\PostComment;
use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\DB;

final class DeleteComment
{
    public function __invoke(PostComment $comment): void
    {
        if ($comment->deleted_at !== null) {
            return;
        }

        DB::transaction(function () use ($comment): void {
            $comment->delete();

            VideoAnalysis::query()
                ->whereKey($comment->analysis_id)
                ->where('comment_count', '>', 0)
                ->decrement('comment_count');
        });
    }
}
