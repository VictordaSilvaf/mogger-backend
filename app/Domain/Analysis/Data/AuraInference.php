<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Data;

use App\Enums\AuraTier;

final readonly class AuraInference
{
    /**
     * @param  array<string, mixed>  $metrics
     * @param  array<string, mixed>  $providerDetail
     */
    public function __construct(
        public AuraTier $tier,
        public int $score,
        public array $metrics,
        public array $providerDetail = [],
    ) {}
}
