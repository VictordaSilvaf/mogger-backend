<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Models\SocialNotification;
use App\Models\User;
use Illuminate\Contracts\Pagination\CursorPaginator;

final class ListNotifications
{
    /**
     * @return CursorPaginator<int, SocialNotification>
     */
    public function __invoke(User $user, int $limit = 20): CursorPaginator
    {
        $limit = min(max($limit, 1), 50);

        return SocialNotification::query()
            ->where('recipient_id', $user->id)
            ->with(['actor.profile'])
            ->latest('created_at')
            ->cursorPaginate($limit);
    }
}
