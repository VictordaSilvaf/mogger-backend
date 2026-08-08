<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\VideoAnalysis;
use App\Models\VideoAnalysisEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VideoAnalysisEvent>
 */
final class VideoAnalysisEventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'analysis_id' => VideoAnalysis::factory(),
            'step' => 'queued',
            'detail' => ['via' => 'factory'],
            'created_at' => now(),
        ];
    }
}
