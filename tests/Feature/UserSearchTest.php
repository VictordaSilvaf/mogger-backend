<?php

declare(strict_types=1);

use App\Models\Profile;
use App\Models\User;

it('searches public profiles by username and display name', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->create([
        'username' => 'AdaLovelace',
        'username_normalized' => 'adalovelace',
        'display_name' => 'Ada Lovelace',
        'is_public_profile' => true,
    ]);
    Profile::factory()->create([
        'username' => 'grace',
        'username_normalized' => 'grace',
        'display_name' => 'Grace Hopper',
        'is_public_profile' => true,
    ]);
    Profile::factory()->private()->create([
        'username' => 'hiddenada',
        'username_normalized' => 'hiddenada',
        'display_name' => 'Hidden Ada',
    ]);

    $this->actingAs($viewer)
        ->getJson('/api/v1/users/search?q=ada')
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.username', 'AdaLovelace');

    $this->actingAs($viewer)
        ->getJson('/api/v1/users/search?q=hopper')
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.username', 'grace');
});

it('does not leak private profiles in search', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->private()->create([
        'username' => 'secret',
        'username_normalized' => 'secret',
        'display_name' => 'Secret User',
    ]);

    $this->actingAs($viewer)
        ->getJson('/api/v1/users/search?q=secret')
        ->assertSuccessful()
        ->assertJsonCount(0, 'data');
});

it('limits search results to 30', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()
        ->count(35)
        ->sequence(fn (Illuminate\Database\Eloquent\Factories\Sequence $sequence): array => [
            'username' => 'moguser'.$sequence->index,
            'display_name' => 'Mogger Fan',
            'is_public_profile' => true,
        ])
        ->create();

    $this->actingAs($viewer)
        ->getJson('/api/v1/users/search?q=mog&limit=30')
        ->assertSuccessful()
        ->assertJsonCount(30, 'data');
});

it('validates the search query', function (): void {
    $this->actingAs(User::factory()->create())
        ->getJson('/api/v1/users/search')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['q']);
});

it('requires authentication to search users', function (): void {
    $this->getJson('/api/v1/users/search?q=ada')->assertUnauthorized();
});

it('shows a public profile by username', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->create([
        'username' => 'Ada_1',
        'username_normalized' => 'ada_1',
        'is_public_profile' => true,
    ]);

    $response = $this->actingAs($viewer)
        ->getJson('/api/v1/users/Ada_1');

    $response->assertSuccessful()
        ->assertJsonPath('data.username', 'Ada_1');

    expect($response->json('data'))->not->toHaveKey('email');
});

it('shows a public profile case-insensitively', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->create([
        'username' => 'Ada',
        'username_normalized' => 'ada',
        'is_public_profile' => true,
    ]);

    $this->actingAs($viewer)
        ->getJson('/api/v1/users/ADA')
        ->assertSuccessful()
        ->assertJsonPath('data.username', 'Ada');
});

it('returns not found for a private profile to another user', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->private()->create([
        'username' => 'secret',
        'username_normalized' => 'secret',
    ]);

    $this->actingAs($viewer)
        ->getJson('/api/v1/users/secret')
        ->assertNotFound();
});

it('allows the owner to view a private profile by username', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->private()->create([
        'username' => 'secret',
        'username_normalized' => 'secret',
    ]);

    $this->actingAs($user)
        ->getJson('/api/v1/users/secret')
        ->assertSuccessful()
        ->assertJsonPath('data.username', 'secret')
        ->assertJsonPath('data.is_public_profile', false);
});

it('returns not found for an unknown username', function (): void {
    $this->actingAs(User::factory()->create())
        ->getJson('/api/v1/users/nobody')
        ->assertNotFound();
});

it('requires authentication to view a user profile', function (): void {
    Profile::factory()->create([
        'username' => 'ada',
        'username_normalized' => 'ada',
        'is_public_profile' => true,
    ]);

    $this->getJson('/api/v1/users/ada')->assertUnauthorized();
});
