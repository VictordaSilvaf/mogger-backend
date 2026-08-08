<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Contracts;

use App\Enums\AuraTier;
use App\Models\VideoAnalysis;

interface ComputesAura
{
    /**
     * @return array{
     *     tier: AuraTier,
     *     score: int,
     *     metrics: array<string, mixed>,
     *     steps: list<array{name: string, detail: array<string, mixed>}>
     * }
     */
    public function __invoke(VideoAnalysis $analysis): array;
}
