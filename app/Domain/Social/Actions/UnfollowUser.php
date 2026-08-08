<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Models\Follow;
use App\Models\User;

final class UnfollowUser
{
    public function __invoke(User $follower, User $target): void
    {
        Follow::query()
            ->where('follower_id', $follower->id)
            ->where('following_id', $target->id)
            ->delete();
    }
}
