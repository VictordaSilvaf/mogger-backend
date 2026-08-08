<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\PostComment;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PostComment>
 */
final class PostCommentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'analysis_id' => VideoAnalysis::factory()->public()->completed(),
            'user_id' => User::factory(),
            'body' => fake()->sentence(),
            'parent_id' => null,
            'like_count' => 0,
        ];
    }
}
