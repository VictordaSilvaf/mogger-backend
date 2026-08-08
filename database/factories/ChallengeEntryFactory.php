<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AuraTier;
use App\Models\Challenge;
use App\Models\ChallengeEntry;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChallengeEntry>
 */
final class ChallengeEntryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'challenge_id' => Challenge::factory(),
            'user_id' => User::factory(),
            'analysis_id' => VideoAnalysis::factory()->public()->completed(),
            'score' => 150,
            'tier_id' => AuraTier::Rara,
        ];
    }
}
