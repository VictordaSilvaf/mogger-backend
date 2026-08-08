<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ChallengeStatus;
use App\Enums\ChallengeType;
use App\Models\Challenge;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Challenge>
 */
final class ChallengeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => ChallengeType::Weekly,
            'status' => ChallengeStatus::Active,
            'title' => [
                'pt-BR' => 'Semana Cósmica',
                'en' => 'Cosmic Week',
                'es' => 'Semana Cósmica',
            ],
            'description' => [
                'pt-BR' => 'Poste medições públicas e some o máximo de aura esta semana.',
                'en' => 'Post public readings and stack the most aura this week.',
                'es' => 'Publica mediciones y suma el máximo de aura esta semana.',
            ],
            'rules' => [
                'min_visibility' => 'public',
                'scoring' => 'sum_score',
            ],
            'reward_xp' => 120,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(6),
            'created_by' => null,
            'opponent_analysis_id' => null,
            'opponent_user_id' => null,
        ];
    }

    public function draft(): self
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ChallengeStatus::Draft,
        ]);
    }

    public function ended(): self
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ChallengeStatus::Ended,
            'ends_at' => now()->subDay(),
        ]);
    }

    public function duel(): self
    {
        return $this->state(fn (array $attributes): array => [
            'type' => ChallengeType::Duel,
            'status' => ChallengeStatus::Active,
            'title' => [
                'pt-BR' => 'Duelo',
                'en' => 'Duel',
                'es' => 'Duelo',
            ],
            'description' => [
                'pt-BR' => 'Supere o score do oponente.',
                'en' => 'Beat the opponent score.',
                'es' => 'Supera el score del oponente.',
            ],
            'rules' => [
                'target_score' => 100,
                'scoring' => 'beat_score',
            ],
            'reward_xp' => 75,
            'starts_at' => now(),
            'ends_at' => now()->addHours(48),
        ]);
    }
}
