<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Actions;

use App\Domain\Analysis\Events\AnalysisQueued;
use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Models\VideoAnalysis;

final class ConfirmUpload
{
    public function __invoke(VideoAnalysis $analysis): VideoAnalysis
    {
        if (in_array($analysis->status, [
            VideoAnalysisStatus::Queued,
            VideoAnalysisStatus::Processing,
            VideoAnalysisStatus::Completed,
        ], true)) {
            return $analysis;
        }

        abort_unless($analysis->status === VideoAnalysisStatus::PendingUpload, 409);

        $analysis->update([
            'status' => VideoAnalysisStatus::Queued,
            'posted_at' => $analysis->visibility === ProfileVisibility::Public
                ? now()
                : $analysis->posted_at,
        ]);

        $analysis->events()->create([
            'step' => 'queued',
            'detail' => ['via' => 'confirm-upload'],
        ]);

        $analysis = $analysis->refresh();

        AnalysisQueued::dispatch($analysis);

        return $analysis;
    }
}
