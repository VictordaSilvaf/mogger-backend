<?php

declare(strict_types=1);

use App\Domain\Auth\Events\UserLoggedIn;
use App\Domain\Auth\Events\UserRegistered;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;

it('registers a user and returns a sanctum token', function (): void {
    Event::fake([UserRegistered::class]);

    $this->postJson('/api/v1/auth/register', [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'password' => 'password1',
        'password_confirmation' => 'password1',
    ])
        ->assertCreated()
        ->assertJsonPath('data.user.email', 'ada@example.com')
        ->assertJsonPath('data.profile', null)
        ->assertJsonStructure(['data' => ['token', 'user' => ['id', 'name', 'email']]]);

    Event::assertDispatched(UserRegistered::class);
    $this->assertDatabaseHas('users', ['email' => 'ada@example.com']);
});

it('rejects invalid registration payloads', function (): void {
    $this->postJson('/api/v1/auth/register', [
        'name' => '',
        'email' => 'not-an-email',
        'password' => 'short',
        'password_confirmation' => 'mismatch',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});

it('rejects duplicate emails on register', function (): void {
    User::factory()->create(['email' => 'ada@example.com']);

    $this->postJson('/api/v1/auth/register', [
        'name' => 'Ada',
        'email' => 'ada@example.com',
        'password' => 'password1',
        'password_confirmation' => 'password1',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('logs in with valid credentials', function (): void {
    $user = User::factory()->create([
        'email' => 'ada@example.com',
        'password' => 'password1',
    ]);
    Event::fake([UserLoggedIn::class]);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'ada@example.com',
        'password' => 'password1',
    ])
        ->assertSuccessful()
        ->assertJsonPath('data.user.id', $user->id)
        ->assertJsonPath('data.profile', null)
        ->assertJsonStructure(['data' => ['token']]);

    Event::assertDispatched(UserLoggedIn::class);
});

it('includes the profile on login when it exists', function (): void {
    $user = User::factory()->create([
        'email' => 'ada@example.com',
        'password' => 'password1',
    ]);
    Profile::factory()->for($user)->create(['username' => 'ada']);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'ada@example.com',
        'password' => 'password1',
    ])
        ->assertSuccessful()
        ->assertJsonPath('data.profile.username', 'ada');
});

it('rejects invalid login credentials', function (): void {
    User::factory()->create([
        'email' => 'ada@example.com',
        'password' => 'password1',
    ]);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'ada@example.com',
        'password' => 'wrong-password',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('returns the authenticated user from me', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->getJson('/api/v1/auth/me')
        ->assertSuccessful()
        ->assertJsonPath('data.user.id', $user->id)
        ->assertJsonPath('data.profile', null);
});

it('returns the profile on me when it exists', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['username' => 'ada']);

    $this->actingAs($user)
        ->getJson('/api/v1/auth/me')
        ->assertSuccessful()
        ->assertJsonPath('data.profile.username', 'ada');
});

it('requires authentication for me', function (): void {
    $this->getJson('/api/v1/auth/me')->assertUnauthorized();
});

it('logs out and revokes the current token', function (): void {
    $user = User::factory()->create();
    $token = $user->createToken('mobile')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/auth/logout')
        ->assertNoContent();

    expect($user->tokens()->count())->toBe(0);

    Auth::forgetGuards();

    $this->withToken($token)
        ->getJson('/api/v1/auth/me')
        ->assertUnauthorized();
});

it('requires authentication for logout', function (): void {
    $this->postJson('/api/v1/auth/logout')->assertUnauthorized();
});

it('logs out when authenticated without a personal access token', function (): void {
    $this->actingAs(User::factory()->create())
        ->postJson('/api/v1/auth/logout')
        ->assertNoContent();
});

it('rejects empty login payloads', function (): void {
    $this->postJson('/api/v1/auth/login', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'password']);
});

it('rate limits login attempts', function (): void {
    User::factory()->create([
        'email' => 'ada@example.com',
        'password' => 'password1',
    ]);

    foreach (range(1, 5) as $attempt) {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'ada@example.com',
            'password' => 'wrong-password',
        ])->assertUnprocessable();
    }

    $this->postJson('/api/v1/auth/login', [
        'email' => 'ada@example.com',
        'password' => 'wrong-password',
    ])->assertTooManyRequests();
});
