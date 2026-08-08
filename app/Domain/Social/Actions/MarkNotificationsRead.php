<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Models\SocialNotification;
use App\Models\User;

final class MarkNotificationsRead
{
    public function __invoke(User $user): int
    {
        return SocialNotification::query()
            ->where('recipient_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
