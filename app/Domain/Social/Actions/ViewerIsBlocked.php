<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Models\User;
use App\Models\UserBlock;

final class ViewerIsBlocked
{
    public function __invoke(?User $viewer, string $targetUserId): bool
    {
        if ($viewer === null || $viewer->id === $targetUserId) {
            return false;
        }

        return UserBlock::query()
            ->where(function ($query) use ($viewer, $targetUserId): void {
                $query->where('blocker_id', $viewer->id)->where('blocked_id', $targetUserId);
            })
            ->orWhere(function ($query) use ($viewer, $targetUserId): void {
                $query->where('blocker_id', $targetUserId)->where('blocked_id', $viewer->id);
            })
            ->exists();
    }

    /**
     * @return list<string>
     */
    public function blockedUserIds(User $viewer): array
    {
        $blocked = UserBlock::query()
            ->where('blocker_id', $viewer->id)
            ->pluck('blocked_id');

        $blockedBy = UserBlock::query()
            ->where('blocked_id', $viewer->id)
            ->pluck('blocker_id');

        /** @var list<string> $ids */
        $ids = $blocked->merge($blockedBy)->unique()->values()->all();

        return $ids;
    }
}
