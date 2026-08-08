<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AuraTier;
use App\Models\VideoAnalysis;
use App\Models\VideoAnalysisResult;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VideoAnalysisResult>
 */
final class VideoAnalysisResultFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'analysis_id' => VideoAnalysis::factory()->completed(),
            'tier_id' => AuraTier::Rara,
            'score' => 180,
            'metrics' => [
                'stub' => true,
                'energy' => 0.4,
            ],
        ];
    }
}
