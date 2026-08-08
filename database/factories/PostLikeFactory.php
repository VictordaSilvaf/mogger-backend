<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\PostLike;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PostLike>
 */
final class PostLikeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'analysis_id' => VideoAnalysis::factory()->public()->completed(),
            'user_id' => User::factory(),
            'created_at' => now(),
        ];
    }
}
