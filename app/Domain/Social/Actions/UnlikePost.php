<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Models\PostLike;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\DB;

final class UnlikePost
{
    public function __invoke(User $user, VideoAnalysis $analysis): void
    {
        DB::transaction(function () use ($user, $analysis): void {
            $deleted = PostLike::query()
                ->where('analysis_id', $analysis->id)
                ->where('user_id', $user->id)
                ->delete();

            if ($deleted > 0) {
                VideoAnalysis::query()
                    ->whereKey($analysis->id)
                    ->where('like_count', '>', 0)
                    ->decrement('like_count');
            }
        });
    }
}
