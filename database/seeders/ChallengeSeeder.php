<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ChallengeStatus;
use App\Enums\ChallengeType;
use App\Models\Challenge;
use Illuminate\Database\Seeder;

final class ChallengeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        Challenge::query()->firstOrCreate(
            ['type' => ChallengeType::Weekly, 'status' => ChallengeStatus::Active],
            [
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
                'starts_at' => $now->copy()->subDay(),
                'ends_at' => $now->copy()->addDays(6),
            ],
        );

        Challenge::query()->firstOrCreate(
            ['type' => ChallengeType::Monthly, 'status' => ChallengeStatus::Active],
            [
                'title' => [
                    'pt-BR' => 'Liga Mensal de Aura',
                    'en' => 'Monthly Aura League',
                    'es' => 'Liga Mensual de Aura',
                ],
                'description' => [
                    'pt-BR' => 'O maior score público do mês leva a coroa.',
                    'en' => 'Highest public score of the month takes the crown.',
                    'es' => 'El mayor score público del mes se lleva la corona.',
                ],
                'rules' => [
                    'min_visibility' => 'public',
                    'scoring' => 'best_score',
                ],
                'reward_xp' => 300,
                'starts_at' => $now->copy()->startOfMonth(),
                'ends_at' => $now->copy()->endOfMonth(),
            ],
        );

        Challenge::query()->firstOrCreate(
            ['type' => ChallengeType::Community, 'status' => ChallengeStatus::Active],
            [
                'title' => [
                    'pt-BR' => 'Meta da Comunidade',
                    'en' => 'Community Goal',
                    'es' => 'Meta de la Comunidad',
                ],
                'description' => [
                    'pt-BR' => 'Juntos vamos chegar a 100 medições públicas.',
                    'en' => 'Together hit 100 public measurements.',
                    'es' => 'Juntos lleguemos a 100 mediciones públicas.',
                ],
                'rules' => [
                    'target_public_posts' => 100,
                ],
                'reward_xp' => 80,
                'starts_at' => $now->copy()->subDays(2),
                'ends_at' => $now->copy()->addDays(12),
            ],
        );

        Challenge::query()->firstOrCreate(
            ['type' => ChallengeType::TierHunt, 'status' => ChallengeStatus::Active],
            [
                'title' => [
                    'pt-BR' => 'Caça à Épica',
                    'en' => 'Hunt for Epic',
                    'es' => 'Caza de Épica',
                ],
                'description' => [
                    'pt-BR' => 'Publique uma leitura Épica ou superior.',
                    'en' => 'Post an Epic or higher reading.',
                    'es' => 'Publica una lectura Épica o superior.',
                ],
                'rules' => [
                    'min_tier' => 'epica',
                    'min_visibility' => 'public',
                ],
                'reward_xp' => 150,
                'starts_at' => $now,
                'ends_at' => $now->copy()->addDays(10),
            ],
        );

        Challenge::query()->firstOrCreate(
            ['type' => ChallengeType::Streak, 'status' => ChallengeStatus::Active],
            [
                'title' => [
                    'pt-BR' => 'Streak de 5 dias',
                    'en' => '5-day streak',
                    'es' => 'Racha de 5 días',
                ],
                'description' => [
                    'pt-BR' => 'Meça em 5 dias seguidos.',
                    'en' => 'Measure on 5 consecutive days.',
                    'es' => 'Mide 5 días seguidos.',
                ],
                'rules' => [
                    'target_streak' => 5,
                ],
                'reward_xp' => 100,
                'starts_at' => $now,
                'ends_at' => $now->copy()->addDays(14),
            ],
        );
    }
}
