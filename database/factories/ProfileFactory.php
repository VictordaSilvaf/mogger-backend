<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AuraTier;
use App\Enums\ProfileVisibility;
use App\Enums\SubscriptionTier;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
final class ProfileFactory extends Factory
{
    public function configure(): static
    {
        return $this->afterMaking(function (Profile $profile): void {
            $profile->setAttribute('username_normalized', mb_strtolower((string) $profile->username));
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $username = fake()->unique()->regexify('[A-Za-z][A-Za-z0-9_]{7}');

        return [
            'user_id' => User::factory(),
            'username' => $username,
            'username_normalized' => mb_strtolower($username),
            'display_name' => fake()->name(),
            'bio' => fake()->sentence(),
            'default_visibility' => ProfileVisibility::Public,
            'is_public_profile' => true,
            'avatar_path' => null,
            'banner_path' => null,
            'xp' => 0,
            'level' => 1,
            'aura_tier' => AuraTier::Comum,
            'subscription_tier' => SubscriptionTier::Free,
            'subscription_expires_at' => null,
        ];
    }

    public function private(): self
    {
        return $this->state(fn (array $attributes): array => [
            'is_public_profile' => false,
            'default_visibility' => ProfileVisibility::Private,
        ]);
    }
}
