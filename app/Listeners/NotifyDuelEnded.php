<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Challenge\Events\DuelEnded;
use App\Enums\SocialNotificationType;
use App\Jobs\SendExpoPushJob;
use App\Models\SocialNotification;

final class NotifyDuelEnded
{
    public function handle(DuelEnded $event): void
    {
        if ($event->winner->id === $event->opponent->id) {
            return;
        }

        SocialNotification::query()->create([
            'recipient_id' => $event->opponent->id,
            'actor_id' => $event->winner->id,
            'type' => SocialNotificationType::DuelEnded,
            'analysis_id' => $event->challenge->opponent_analysis_id,
        ]);

        SendExpoPushJob::dispatch(
            $event->opponent->id,
            'Mogger',
            'você venceu o duelo',
            [
                'type' => SocialNotificationType::DuelEnded->value,
                'challengeId' => $event->challenge->id,
                'analysisId' => $event->challenge->opponent_analysis_id,
            ],
        );
    }
}
