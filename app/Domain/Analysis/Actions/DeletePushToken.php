<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Actions;

use App\Models\DevicePushToken;
use App\Models\User;

final class DeletePushToken
{
    /**
     * @param  array{token: string, platform?: string}  $data
     */
    public function __invoke(User $user, array $data): void
    {
        DevicePushToken::query()
            ->where('user_id', $user->id)
            ->where('token', $data['token'])
            ->delete();
    }
}
