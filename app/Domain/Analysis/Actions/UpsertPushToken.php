<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Actions;

use App\Enums\PushPlatform;
use App\Models\DevicePushToken;
use App\Models\User;

final class UpsertPushToken
{
    /**
     * @param  array{token: string, platform: string}  $data
     */
    public function __invoke(User $user, array $data): DevicePushToken
    {
        return DevicePushToken::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'token' => $data['token'],
            ],
            [
                'platform' => PushPlatform::from($data['platform']),
            ],
        );
    }
}
