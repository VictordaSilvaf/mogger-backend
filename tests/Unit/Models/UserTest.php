<?php

declare(strict_types=1);

use App\Models\User;

test('to array', function (): void {
    $user = User::factory()->create()->refresh();

    expect(array_keys($user->toArray()))
        ->toBe([
            'id',
            'name',
            'email',
            'email_verified_at',
            'created_at',
            'updated_at',
        ]);
});

it('can be created with a profile', function (): void {
    $user = User::factory()->withProfile()->create();

    expect($user->profile)->not->toBeNull()
        ->and($user->profile?->user_id)->toBe($user->id);
});
