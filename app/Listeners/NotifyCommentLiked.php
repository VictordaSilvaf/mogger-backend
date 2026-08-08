<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Social\Events\CommentLiked;
use App\Enums\SocialNotificationType;
use App\Jobs\SendExpoPushJob;
use App\Models\SocialNotification;

final class NotifyCommentLiked
{
    public function handle(CommentLiked $event): void
    {
        if ($event->actor->id === $event->comment->user_id) {
            return;
        }

        SocialNotification::query()->create([
            'recipient_id' => $event->comment->user_id,
            'actor_id' => $event->actor->id,
            'type' => SocialNotificationType::CommentLike,
            'analysis_id' => $event->comment->analysis_id,
            'comment_id' => $event->comment->id,
        ]);

        $event->actor->loadMissing('profile');
        $profile = $event->actor->profile;
        $displayName = $profile === null ? null : $profile->display_name;
        $actorName = is_string($displayName) && $displayName !== '' ? $displayName : $event->actor->name;

        SendExpoPushJob::dispatch(
            $event->comment->user_id,
            'Mogger',
            ($actorName !== '' ? $actorName : 'Alguém').' curtiu seu comentário',
            ['type' => SocialNotificationType::CommentLike->value, 'analysisId' => $event->comment->analysis_id],
        );
    }
}
