<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Social\Events\PostLiked;
use App\Enums\SocialNotificationType;
use App\Jobs\SendExpoPushJob;
use App\Models\SocialNotification;

final class NotifyPostLiked
{
    public function handle(PostLiked $event): void
    {
        if ($event->actor->id === $event->analysis->user_id) {
            return;
        }

        SocialNotification::query()->create([
            'recipient_id' => $event->analysis->user_id,
            'actor_id' => $event->actor->id,
            'type' => SocialNotificationType::PostLike,
            'analysis_id' => $event->analysis->id,
        ]);

        $event->actor->loadMissing('profile');
        $profile = $event->actor->profile;
        $displayName = $profile === null ? null : $profile->display_name;
        $actorName = is_string($displayName) && $displayName !== '' ? $displayName : $event->actor->name;

        SendExpoPushJob::dispatch(
            $event->analysis->user_id,
            'Mogger',
            ($actorName !== '' ? $actorName : 'Alguém').' curtiu sua publicação',
            ['type' => SocialNotificationType::PostLike->value, 'analysisId' => $event->analysis->id],
        );
    }
}
