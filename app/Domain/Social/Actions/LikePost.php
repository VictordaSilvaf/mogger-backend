<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Domain\Social\Events\PostLiked;
use App\Models\PostLike;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\DB;

final class LikePost
{
    public function __invoke(User $user, VideoAnalysis $analysis): PostLike
    {
        return DB::transaction(function () use ($user, $analysis): PostLike {
            $like = PostLike::query()->firstOrCreate([
                'analysis_id' => $analysis->id,
                'user_id' => $user->id,
            ]);

            if ($like->wasRecentlyCreated) {
                VideoAnalysis::query()->whereKey($analysis->id)->increment('like_count');
                PostLiked::dispatch($user, $analysis);
            }

            return $like;
        });
    }
}
