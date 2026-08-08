<?php

declare(strict_types=1);

use App\Models\Profile;
use App\Models\User;

test('to array', function (): void {
    $profile = Profile::factory()->create()->refresh();

    expect(array_keys($profile->toArray()))
        ->toBe([
            'id',
            'user_id',
            'username',
            'display_name',
            'bio',
            'default_visibility',
            'is_public_profile',
            'avatar_path',
            'banner_path',
            'xp',
            'level',
            'aura_tier',
            'subscription_tier',
            'subscription_expires_at',
            'created_at',
            'updated_at',
        ]);
});

it('belongs to a user', function (): void {
    $user = User::factory()->create();
    $profile = Profile::factory()->for($user)->create();

    expect($profile->user->is($user))->toBeTrue()
        ->and($user->profile?->is($profile))->toBeTrue();
});
