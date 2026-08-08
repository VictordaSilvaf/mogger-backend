<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AppVersionPolicy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AppVersionPolicy>
 */
final class AppVersionPolicyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'min_version' => '1.0.0',
            'latest_version' => '1.2.0',
            'force_update' => false,
            'message' => fake()->optional()->sentence(),
        ];
    }

    public function forcingUpdate(): self
    {
        return $this->state(fn (array $attributes): array => [
            'force_update' => true,
            'message' => 'Please update Mogger to continue.',
        ]);
    }
}
