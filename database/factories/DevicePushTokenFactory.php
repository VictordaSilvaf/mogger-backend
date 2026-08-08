<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PushPlatform;
use App\Models\DevicePushToken;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DevicePushToken>
 */
final class DevicePushTokenFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'token' => 'ExponentPushToken['.fake()->unique()->regexify('[A-Za-z0-9]{22}').']',
            'platform' => PushPlatform::Android,
        ];
    }
}
