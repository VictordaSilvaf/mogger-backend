<?php

declare(strict_types=1);

use App\Enums\SubscriptionTier;
use App\Models\Profile;
use App\Models\User;

it('applies an initial purchase entitlement and unlocks vip quota', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $expiresAt = now()->addMonth();

    $this->postJson('/webhooks/revenuecat', [
        'event' => [
            'type' => 'INITIAL_PURCHASE',
            'app_user_id' => $user->id,
            'entitlement_ids' => ['Ascending'],
            'expiration_at_ms' => $expiresAt->getTimestampMs(),
        ],
    ], [
        'Authorization' => 'Bearer test-rc-secret',
    ])
        ->assertSuccessful()
        ->assertJsonPath('ok', true);

    $profile = $user->profile?->refresh();

    expect($profile?->subscription_tier)->toBe(SubscriptionTier::Ascendente)
        ->and($profile?->revenuecat_app_user_id)->toBe($user->id)
        ->and($profile?->subscription_expires_at?->timestamp)->toBe($expiresAt->timestamp);

    $this->actingAs($user)
        ->getJson('/api/v1/me/quota')
        ->assertSuccessful()
        ->assertJsonPath('tier', 'ascendente')
        ->assertJsonPath('dailyLimit', 3)
        ->assertJsonPath('monthlyLimit', 20)
        ->assertJsonPath('priority', 10);
});

it('rejects webhooks without a valid bearer secret', function (): void {
    $this->postJson('/webhooks/revenuecat', [
        'event' => ['type' => 'INITIAL_PURCHASE'],
    ])->assertUnauthorized();

    $this->postJson('/webhooks/revenuecat', [
        'event' => ['type' => 'INITIAL_PURCHASE'],
    ], [
        'Authorization' => 'Bearer wrong-secret',
    ])->assertUnauthorized();
});

it('maps expiration events back to free', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->subscribed(SubscriptionTier::Ascendente)->create([
        'revenuecat_app_user_id' => 'rc-alias-1',
    ]);

    $this->postJson('/webhooks/revenuecat', [
        'event' => [
            'type' => 'EXPIRATION',
            'app_user_id' => 'rc-alias-1',
            'entitlement_ids' => ['Ascending'],
        ],
    ], [
        'Authorization' => 'Bearer test-rc-secret',
    ])->assertSuccessful();

    expect($user->profile?->refresh()->subscription_tier)->toBe(SubscriptionTier::Free);
});

it('syncs subscription from the client as a best effort', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $expiresAt = now()->addDays(14);

    $this->actingAs($user)
        ->putJson('/api/v1/me/subscription', [
            'subscription_tier' => 'lendario',
            'subscription_expires_at' => $expiresAt->toIso8601String(),
            'revenuecat_app_user_id' => 'rc-user-9',
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.subscription_tier', 'lendario')
        ->assertJsonPath('data.revenuecat_app_user_id', 'rc-user-9');

    expect($user->profile?->refresh()->subscription_tier)->toBe(SubscriptionTier::Lendario)
        ->and($user->profile?->revenuecat_app_user_id)->toBe('rc-user-9');
});

it('requires authentication to sync subscription', function (): void {
    $this->putJson('/api/v1/me/subscription', [
        'subscription_tier' => 'ascendente',
    ])->assertUnauthorized();
});
