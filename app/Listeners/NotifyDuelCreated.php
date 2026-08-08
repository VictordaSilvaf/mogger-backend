<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Challenge\Events\DuelCreated;
use App\Enums\SocialNotificationType;
use App\Jobs\SendExpoPushJob;
use App\Models\SocialNotification;

final class NotifyDuelCreated
{
    public function handle(DuelCreated $event): void
    {
        if ($event->creator->id === $event->opponent->id) {
            return;
        }

        SocialNotification::query()->create([
            'recipient_id' => $event->opponent->id,
            'actor_id' => $event->creator->id,
            'type' => SocialNotificationType::Duel,
            'analysis_id' => $event->challenge->opponent_analysis_id,
        ]);

        $event->creator->loadMissing('profile');
        $profile = $event->creator->profile;
        $displayName = $profile === null ? null : $profile->display_name;
        $actorName = is_string($displayName) && $displayName !== '' ? $displayName : $event->creator->name;

        SendExpoPushJob::dispatch(
            $event->opponent->id,
            'Mogger',
            ($actorName !== '' ? $actorName : 'Alguém').' te desafiou para um duelo',
            [
                'type' => SocialNotificationType::Duel->value,
                'challengeId' => $event->challenge->id,
                'analysisId' => $event->challenge->opponent_analysis_id,
            ],
        );
    }
}
