<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Analysis\Events\AnalysisQueued;
use App\Jobs\ProcessAuraAnalysisJob;

final class QueueAuraAnalysis
{
    public function handle(AnalysisQueued $event): void
    {
        ProcessAuraAnalysisJob::dispatch($event->analysis);
    }
}
