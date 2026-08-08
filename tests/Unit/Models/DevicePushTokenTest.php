<?php

declare(strict_types=1);

use App\Models\DevicePushToken;
use App\Models\User;

test('to array', function (): void {
    $token = DevicePushToken::factory()->create()->refresh();

    expect(array_keys($token->toArray()))
        ->toBe([
            'id',
            'user_id',
            'token',
            'platform',
            'created_at',
            'updated_at',
        ]);
});

it('belongs to a user', function (): void {
    $user = User::factory()->create();
    $token = DevicePushToken::factory()->for($user)->create();

    expect($token->user->is($user))->toBeTrue()
        ->and($user->pushTokens->contains($token))->toBeTrue();
});
