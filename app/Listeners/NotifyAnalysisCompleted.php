<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Analysis\Events\AnalysisCompleted;
use App\Enums\ProfileVisibility;
use App\Jobs\SendExpoPushJob;

final class NotifyAnalysisCompleted
{
    public function handle(AnalysisCompleted $event): void
    {
        $analysis = $event->analysis->loadMissing('result');
        $result = $analysis->result;

        if ($result === null) {
            return;
        }

        $bonusXp = 25 + (int) round($result->score / 20);

        if ($analysis->visibility === ProfileVisibility::Public) {
            $bonusXp += 15;
        }

        if ($analysis->challenge_id !== null) {
            $bonusXp += 20;
        }

        $tier = mb_strtoupper($result->tier_id->value);
        $body = "Sua leitura ficou {$tier} (+{$result->score})";

        if ($bonusXp > 0) {
            $body .= " · +{$bonusXp} XP";
        }

        $body .= '.';

        SendExpoPushJob::dispatch(
            $analysis->user_id,
            'Aura pronta',
            $body,
            [
                'analysisId' => $analysis->id,
                'type' => 'analysis_completed',
            ],
        );
    }
}
