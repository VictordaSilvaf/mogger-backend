<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Models\Follow;
use App\Models\User;
use App\Models\VideoAnalysis;

final class CountSocialProfile
{
    public function __construct(private ViewerIsBlocked $viewerIsBlocked) {}

    /**
     * @return array{posts: int, followers: int, following: int}
     */
    public function __invoke(User $viewer, User $target): array
    {
        abort_if(($this->viewerIsBlocked)($viewer, $target->id), 404);

        return [
            'posts' => VideoAnalysis::query()
                ->where('user_id', $target->id)
                ->where('status', VideoAnalysisStatus::Completed)
                ->where('visibility', ProfileVisibility::Public)
                ->count(),
            'followers' => Follow::query()->where('following_id', $target->id)->count(),
            'following' => Follow::query()->where('follower_id', $target->id)->count(),
        ];
    }
}
