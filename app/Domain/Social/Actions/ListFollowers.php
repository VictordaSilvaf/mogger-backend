<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Support\Collection;

final class ListFollowers
{
    public function __construct(private ViewerIsBlocked $viewerIsBlocked) {}

    /**
     * @return Collection<int, User>
     */
    public function __invoke(User $viewer, User $target, int $limit = 80): Collection
    {
        abort_if(($this->viewerIsBlocked)($viewer, $target->id), 404);

        $limit = min(max($limit, 1), 80);

        $followerIds = Follow::query()
            ->where('following_id', $target->id)
            ->latest('created_at')
            ->limit($limit)
            ->pluck('follower_id');

        $order = [];
        $position = 0;

        foreach ($followerIds as $followerId) {
            if (is_string($followerId)) {
                $order[$followerId] = $position;
                $position++;
            }
        }

        return User::query()
            ->with('profile')
            ->whereIn('id', $followerIds)
            ->get()
            ->sortBy(fn (User $user): int => $order[$user->id] ?? PHP_INT_MAX)
            ->values();
    }
}
