<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Events;

use App\Models\VideoAnalysis;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class AnalysisCompleted implements ShouldDispatchAfterCommit
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public VideoAnalysis $analysis) {}
}
