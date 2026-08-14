<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Actions;

use App\Domain\Analysis\Contracts\AnalyzesAura;
use App\Domain\Analysis\Contracts\ComputesAura;
use App\Domain\Analysis\Contracts\PreparesVideoForAnalysis;
use App\Enums\AuraTier;
use App\Models\VideoAnalysis;

final class ProcessVideoAura implements ComputesAura
{
    public function __construct(
        private PreparesVideoForAnalysis $prepareVideo,
        private AnalyzesAura $auraAi,
    ) {}

    /**
     * @return array{
     *     tier: AuraTier,
     *     score: int,
     *     metrics: array<string, mixed>,
     *     steps: list<array{name: string, detail: array<string, mixed>}>
     * }
     */
    public function __invoke(VideoAnalysis $analysis): array
    {
        $prepared = ($this->prepareVideo)($analysis);
        $driverName = config('mogger.analysis.ai_driver', 'stub');
        $driverName = is_string($driverName) && $driverName !== '' ? $driverName : 'stub';
        $inference = $this->auraAi->analyze($analysis, $prepared);

        $metrics = [
            ...$inference->metrics,
            'ai_driver' => $driverName,
        ];

        return [
            'tier' => $inference->tier,
            'score' => $inference->score,
            'metrics' => $metrics,
            'steps' => [
                ...$prepared->steps,
                [
                    'name' => 'ai_inference',
                    'detail' => [
                        'driver' => $driverName,
                        ...$inference->providerDetail,
                    ],
                ],
                [
                    'name' => 'compute_metrics',
                    'detail' => $metrics,
                ],
            ],
        ];
    }
}
