<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Social\Events\CommentCreated;
use App\Enums\SocialNotificationType;
use App\Jobs\SendExpoPushJob;
use App\Models\SocialNotification;

final class NotifyCommentCreated
{
    public function handle(CommentCreated $event): void
    {
        $event->actor->loadMissing('profile');
        $event->comment->loadMissing('analysis');
        $analysis = $event->comment->analysis;
        $recipientId = $analysis->user_id;

        if ($event->actor->id === $recipientId) {
            return;
        }

        SocialNotification::query()->create([
            'recipient_id' => $recipientId,
            'actor_id' => $event->actor->id,
            'type' => SocialNotificationType::Comment,
            'analysis_id' => $analysis->id,
            'comment_id' => $event->comment->id,
        ]);

        $profile = $event->actor->profile;
        $displayName = $profile === null ? null : $profile->display_name;
        $actorName = is_string($displayName) && $displayName !== '' ? $displayName : $event->actor->name;

        SendExpoPushJob::dispatch(
            $recipientId,
            'Mogger',
            ($actorName !== '' ? $actorName : 'Alguém').' comentou na sua publicação',
            ['type' => SocialNotificationType::Comment->value, 'analysisId' => $analysis->id],
        );
    }
}
