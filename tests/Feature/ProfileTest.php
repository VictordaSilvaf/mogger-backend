<?php

declare(strict_types=1);

use App\Domain\Profile\Events\ProfileCreated;
use App\Domain\Profile\Events\ProfileUpdated;
use App\Enums\ProfileVisibility;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Event;

it('returns not found when the authenticated user has no profile', function (): void {
    $this->actingAs(User::factory()->create())
        ->getJson('/api/v1/me/profile')
        ->assertNotFound();
});

it('returns the authenticated user profile', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create([
        'username' => 'ada',
        'display_name' => 'Ada Lovelace',
    ]);

    $this->actingAs($user)
        ->getJson('/api/v1/me/profile')
        ->assertSuccessful()
        ->assertJsonPath('data.username', 'ada')
        ->assertJsonPath('data.display_name', 'Ada Lovelace')
        ->assertJsonPath('data.avatar_url', null)
        ->assertJsonPath('data.total_aura', 0)
        ->assertJsonPath('data.measurements', 0)
        ->assertJsonPath('data.best_tier_id', null)
        ->assertJsonPath('data.streak_days', 0)
        ->assertJsonPath('data.last_measure_date', null)
        ->assertJsonPath('data.subscription_expires_at', null)
        ->assertJsonPath('data.revenuecat_app_user_id', null);
});

it('creates a profile for the authenticated user', function (): void {
    $user = User::factory()->create();
    Event::fake([ProfileCreated::class]);

    $this->actingAs($user)
        ->postJson('/api/v1/me/profile', [
            'username' => 'Ada_Lovelace',
            'display_name' => 'Ada',
            'bio' => 'Mathematician',
            'default_visibility' => ProfileVisibility::Public->value,
            'is_public_profile' => true,
        ])
        ->assertCreated()
        ->assertJsonPath('data.username', 'Ada_Lovelace')
        ->assertJsonPath('data.display_name', 'Ada')
        ->assertJsonPath('data.bio', 'Mathematician');

    Event::assertDispatched(ProfileCreated::class);
    $this->assertDatabaseHas('profiles', [
        'user_id' => $user->id,
        'username_normalized' => 'ada_lovelace',
    ]);
});

it('defaults display name to username when omitted', function (): void {
    $this->actingAs(User::factory()->create())
        ->postJson('/api/v1/me/profile', [
            'username' => 'ada',
        ])
        ->assertCreated()
        ->assertJsonPath('data.display_name', 'ada');
});

it('rejects invalid usernames when creating a profile', function (string $username): void {
    $this->actingAs(User::factory()->create())
        ->postJson('/api/v1/me/profile', [
            'username' => $username,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['username']);
})->with([
    'too short' => ['ab'],
    'too long' => [str_repeat('a', 25)],
    'spaces' => ['ada lovelace'],
    'symbols' => ['ada!'],
]);

it('rejects a taken username with a conflict', function (): void {
    Profile::factory()->create(['username' => 'ada', 'username_normalized' => 'ada']);

    $this->actingAs(User::factory()->create())
        ->postJson('/api/v1/me/profile', [
            'username' => 'ADA',
        ])
        ->assertConflict()
        ->assertJsonPath('code', 'USERNAME_TAKEN');
});

it('rejects creating a second profile', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $this->actingAs($user)
        ->postJson('/api/v1/me/profile', [
            'username' => 'another',
        ])
        ->assertConflict()
        ->assertJsonPath('code', 'PROFILE_EXISTS');
});

it('updates the authenticated user profile', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['username' => 'ada', 'bio' => 'Old']);
    Event::fake([ProfileUpdated::class]);

    $this->actingAs($user)
        ->patchJson('/api/v1/me/profile', [
            'bio' => 'New bio',
            'is_public_profile' => false,
            'default_visibility' => ProfileVisibility::Private->value,
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.bio', 'New bio')
        ->assertJsonPath('data.is_public_profile', false)
        ->assertJsonPath('data.default_visibility', 'private');

    Event::assertDispatched(ProfileUpdated::class);
});

it('updates the username when it is available', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['username' => 'ada', 'username_normalized' => 'ada']);

    $this->actingAs($user)
        ->patchJson('/api/v1/me/profile', [
            'username' => 'Ada_2',
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.username', 'Ada_2');

    $this->assertDatabaseHas('profiles', [
        'user_id' => $user->id,
        'username_normalized' => 'ada_2',
    ]);
});

it('allows keeping the same username on update', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['username' => 'Ada', 'username_normalized' => 'ada']);

    $this->actingAs($user)
        ->patchJson('/api/v1/me/profile', [
            'username' => 'Ada',
            'bio' => 'Same username',
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.username', 'Ada')
        ->assertJsonPath('data.bio', 'Same username');
});

it('rejects updating to a taken username', function (): void {
    Profile::factory()->create(['username' => 'taken', 'username_normalized' => 'taken']);
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['username' => 'ada', 'username_normalized' => 'ada']);

    $this->actingAs($user)
        ->patchJson('/api/v1/me/profile', [
            'username' => 'Taken',
        ])
        ->assertConflict()
        ->assertJsonPath('code', 'USERNAME_TAKEN');
});

it('returns not found when updating a missing profile', function (): void {
    $this->actingAs(User::factory()->create())
        ->patchJson('/api/v1/me/profile', [
            'bio' => 'Nope',
        ])
        ->assertNotFound();
});

it('requires authentication for profile routes', function (): void {
    $this->getJson('/api/v1/me/profile')->assertUnauthorized();
    $this->postJson('/api/v1/me/profile', ['username' => 'ada'])->assertUnauthorized();
    $this->patchJson('/api/v1/me/profile', ['bio' => 'x'])->assertUnauthorized();
});
