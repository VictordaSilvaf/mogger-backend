<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Social\Events\UserFollowed;
use App\Enums\SocialNotificationType;
use App\Jobs\SendExpoPushJob;
use App\Models\SocialNotification;

final class NotifyUserFollowed
{
    public function handle(UserFollowed $event): void
    {
        if ($event->follower->id === $event->following->id) {
            return;
        }

        SocialNotification::query()->create([
            'recipient_id' => $event->following->id,
            'actor_id' => $event->follower->id,
            'type' => SocialNotificationType::Follow,
        ]);

        $event->follower->loadMissing('profile');
        $profile = $event->follower->profile;
        $displayName = $profile === null ? null : $profile->display_name;
        $actorName = is_string($displayName) && $displayName !== '' ? $displayName : $event->follower->name;

        SendExpoPushJob::dispatch(
            $event->following->id,
            'Mogger',
            ($actorName !== '' ? $actorName : 'Alguém').' começou a seguir você',
            ['type' => SocialNotificationType::Follow->value, 'analysisId' => null],
        );
    }
}
