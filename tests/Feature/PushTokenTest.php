<?php

declare(strict_types=1);

use App\Enums\PushPlatform;
use App\Models\DevicePushToken;
use App\Models\User;

it('upserts a push token for the authenticated user', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->putJson('/api/v1/me/push-tokens', [
            'token' => 'ExponentPushToken[abc123]',
            'platform' => PushPlatform::Ios->value,
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.token', 'ExponentPushToken[abc123]')
        ->assertJsonPath('data.platform', 'ios');

    $this->actingAs($user)
        ->putJson('/api/v1/me/push-tokens', [
            'token' => 'ExponentPushToken[abc123]',
            'platform' => PushPlatform::Android->value,
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.platform', 'android');

    expect(DevicePushToken::query()->where('user_id', $user->id)->count())->toBe(1)
        ->and(DevicePushToken::query()->where('user_id', $user->id)->first()?->platform)->toBe(PushPlatform::Android);
});

it('deletes a push token for the authenticated user', function (): void {
    $user = User::factory()->create();
    DevicePushToken::factory()->for($user)->create([
        'token' => 'ExponentPushToken[delete-me]',
        'platform' => PushPlatform::Android,
    ]);

    $this->actingAs($user)
        ->deleteJson('/api/v1/me/push-tokens', [
            'token' => 'ExponentPushToken[delete-me]',
            'platform' => 'android',
        ])
        ->assertNoContent();

    $this->assertDatabaseMissing('device_push_tokens', [
        'user_id' => $user->id,
        'token' => 'ExponentPushToken[delete-me]',
    ]);
});

it('requires authentication for push tokens', function (): void {
    $this->putJson('/api/v1/me/push-tokens', [
        'token' => 'ExponentPushToken[abc]',
        'platform' => 'ios',
    ])->assertUnauthorized();

    $this->deleteJson('/api/v1/me/push-tokens', [
        'token' => 'ExponentPushToken[abc]',
        'platform' => 'ios',
    ])->assertUnauthorized();
});

it('validates push token payloads', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->putJson('/api/v1/me/push-tokens', [
            'token' => '',
            'platform' => 'web',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['token', 'platform']);
});
