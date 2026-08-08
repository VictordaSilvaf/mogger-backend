<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Domain\Social\Events\CommentCreated;
use App\Models\PostComment;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class AddComment
{
    /**
     * @param  array{body: string, parent_id?: string|null}  $data
     */
    public function __invoke(User $user, VideoAnalysis $analysis, array $data): PostComment
    {
        $parentId = $data['parent_id'] ?? null;

        if (is_string($parentId) && $parentId !== '') {
            $parent = PostComment::query()
                ->whereKey($parentId)
                ->where('analysis_id', $analysis->id)
                ->first();

            if ($parent === null) {
                throw new NotFoundHttpException;
            }
        } else {
            $parentId = null;
        }

        return DB::transaction(function () use ($user, $analysis, $data, $parentId): PostComment {
            $comment = PostComment::query()->create([
                'analysis_id' => $analysis->id,
                'user_id' => $user->id,
                'body' => mb_trim($data['body']),
                'parent_id' => $parentId,
            ]);

            VideoAnalysis::query()->whereKey($analysis->id)->increment('comment_count');
            CommentCreated::dispatch($user, $comment);

            return $comment;
        });
    }
}
