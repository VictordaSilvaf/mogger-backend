<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Models\User;
use App\Models\UserBlock;

final class UnblockUser
{
    public function __invoke(User $blocker, User $target): void
    {
        UserBlock::query()
            ->where('blocker_id', $blocker->id)
            ->where('blocked_id', $target->id)
            ->delete();
    }
}
