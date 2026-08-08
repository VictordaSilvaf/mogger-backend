<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\SocialNotificationType;
use App\Models\SocialNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SocialNotification>
 */
final class SocialNotificationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'recipient_id' => User::factory(),
            'actor_id' => User::factory(),
            'type' => SocialNotificationType::Follow,
            'analysis_id' => null,
            'comment_id' => null,
            'read_at' => null,
            'created_at' => now(),
        ];
    }
}
