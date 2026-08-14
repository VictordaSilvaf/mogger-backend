<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Domain\Analysis\Actions\ApplyAnalysisRewards;
use App\Domain\Analysis\Contracts\ComputesAura;
use App\Domain\Analysis\Events\AnalysisCompleted;
use App\Domain\Analysis\Events\AnalysisFailed;
use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Models\VideoAnalysis;
use App\Models\VideoAnalysisResult;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

final class ProcessAuraAnalysisJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 120;

    public function __construct(public VideoAnalysis $analysis)
    {
        $this->onQueue('analysis');

        $timeout = config('mogger.analysis.job_timeout');

        if (is_numeric($timeout) && (int) $timeout > 0) {
            $this->timeout = (int) $timeout;
        }
    }

    public function handle(ComputesAura $computeAura, ApplyAnalysisRewards $applyAnalysisRewards): void
    {
        $claimed = VideoAnalysis::query()
            ->whereKey($this->analysis->id)
            ->where('status', VideoAnalysisStatus::Queued)
            ->update(['status' => VideoAnalysisStatus::Processing]);

        if ($claimed === 0) {
            return;
        }

        $analysis = VideoAnalysis::query()->findOrFail($this->analysis->id);

        $analysis->events()->create([
            'step' => 'processing_started',
            'detail' => ['via' => 'ProcessAuraAnalysisJob'],
        ]);

        $computed = $computeAura($analysis);

        VideoAnalysisResult::query()->updateOrCreate(
            ['analysis_id' => $analysis->id],
            [
                'tier_id' => $computed['tier'],
                'score' => $computed['score'],
                'metrics' => $computed['metrics'],
            ],
        );

        foreach ($computed['steps'] as $step) {
            $analysis->events()->create([
                'step' => $step['name'],
                'detail' => $step['detail'],
            ]);
        }

        $analysis->update([
            'status' => VideoAnalysisStatus::Completed,
            'completed_at' => now(),
            'posted_at' => $analysis->visibility === ProfileVisibility::Public && $analysis->posted_at === null
                ? now()
                : $analysis->posted_at,
            'error_message' => null,
        ]);

        $applyAnalysisRewards($analysis->refresh()->load('result'), [
            'tier' => $computed['tier'],
            'score' => $computed['score'],
        ]);

        AnalysisCompleted::dispatch($analysis->refresh()->load('result'));
    }

    public function failed(?Throwable $exception): void
    {
        $analysis = VideoAnalysis::query()->find($this->analysis->id);

        if ($analysis === null) {
            return;
        }

        $analysis->update([
            'status' => VideoAnalysisStatus::Failed,
            'error_message' => $exception?->getMessage() ?? 'Analysis failed.',
        ]);

        $analysis->events()->create([
            'step' => 'failed',
            'detail' => ['message' => $exception?->getMessage() ?? 'Analysis failed.'],
        ]);

        AnalysisFailed::dispatch($analysis->refresh());
    }
}
