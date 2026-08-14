<?php

declare(strict_types=1);

namespace App\Domain\Analysis\AuraAi\Drivers;

use App\Domain\Analysis\Contracts\AnalyzesAura;
use App\Domain\Analysis\Data\AuraInference;
use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Enums\AuraTier;
use App\Models\VideoAnalysis;
use Random\Randomizer;

final class StubAuraAiDriver implements AnalyzesAura
{
    /**
     * @var array<string, array{0: int, 1: int}>
     */
    private const TIER_RANGES = [
        'comum' => [12, 120],
        'rara' => [130, 320],
        'epica' => [340, 580],
        'lendaria' => [600, 820],
        'divina' => [840, 970],
        'cosmica' => [999, 999],
    ];

    public function __construct(private Randomizer $randomizer) {}

    public function analyze(VideoAnalysis $analysis, PreparedVideoMedia $media): AuraInference
    {
        $durationMs = $this->intFeature($media->features, 'durationMs') ?? $analysis->duration_ms ?? 0;
        $fileSizeBytes = $this->intFeature($media->features, 'fileSizeBytes') ?? $analysis->file_size_bytes ?? 0;
        $durationScore = min(1, $durationMs / 60_000);
        $sizeScore = min(1, $fileSizeBytes / (50 * 1024 * 1024));
        $energy = (0.35 * $durationScore) + (0.25 * $sizeScore) + (0.4 * $this->randomizer->getFloat(0.0, 1.0));

        $tier = match (true) {
            $energy > 0.92 => AuraTier::Cosmica,
            $energy > 0.8 => AuraTier::Divina,
            $energy > 0.65 => AuraTier::Lendaria,
            $energy > 0.48 => AuraTier::Epica,
            $energy > 0.3 => AuraTier::Rara,
            default => AuraTier::Comum,
        };

        [$min, $max] = self::TIER_RANGES[$tier->value];
        $score = $min + (int) round($this->randomizer->getFloat(0.0, 1.0) * max(0, $max - $min));

        $framesSampled = $this->intFeature($media->features, 'framesSampled')
            ?? max(8, (int) round(($durationMs > 0 ? $durationMs : 1000) / 1000));

        $metrics = [
            'energy' => $energy,
            'durationMs' => $durationMs,
            'fileSizeBytes' => $fileSizeBytes,
            'framesSampled' => $framesSampled,
            'audioPeakDb' => round(-18 + ($energy * 12), 2),
            'motionIndex' => round($energy * 100, 1),
            'stub' => true,
        ];

        return new AuraInference(
            tier: $tier,
            score: $score,
            metrics: $metrics,
            providerDetail: [
                'driver' => 'stub',
            ],
        );
    }

    /**
     * @param  array<string, mixed>  $features
     */
    private function intFeature(array $features, string $key): ?int
    {
        $value = $features[$key] ?? null;

        if (is_int($value)) {
            return $value;
        }

        if (is_float($value)) {
            return (int) $value;
        }

        if (is_string($value) && is_numeric($value)) {
            return (int) $value;
        }

        return null;
    }
}
