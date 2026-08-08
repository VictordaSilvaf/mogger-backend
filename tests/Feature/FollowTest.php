<?php

declare(strict_types=1);

use App\Models\Challenge;
use App\Models\Follow;
use App\Models\Profile;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\Event;

it('follows another user', function (): void {
    $follower = User::factory()->create();
    Profile::factory()->for($follower)->create();
    $target = User::factory()->create();
    Profile::factory()->for($target)->create();
    Event::fake([App\Domain\Social\Events\UserFollowed::class]);

    $this->actingAs($follower)
        ->postJson('/api/v1/users/'.$target->id.'/follow')
        ->assertCreated()
        ->assertJsonPath('data.following_id', $target->id);

    $this->assertDatabaseHas('follows', [
        'follower_id' => $follower->id,
        'following_id' => $target->id,
    ]);
    Event::assertDispatched(App\Domain\Social\Events\UserFollowed::class);
});

it('is idempotent when already following', function (): void {
    $follower = User::factory()->create();
    Profile::factory()->for($follower)->create();
    $target = User::factory()->create();
    Profile::factory()->for($target)->create();
    Follow::factory()->create([
        'follower_id' => $follower->id,
        'following_id' => $target->id,
    ]);
    Event::fake([App\Domain\Social\Events\UserFollowed::class]);

    $this->actingAs($follower)
        ->postJson('/api/v1/users/'.$target->id.'/follow')
        ->assertCreated();

    expect(Follow::query()->count())->toBe(1);
    Event::assertNotDispatched(App\Domain\Social\Events\UserFollowed::class);
});

it('rejects following yourself', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $this->actingAs($user)
        ->postJson('/api/v1/users/'.$user->id.'/follow')
        ->assertUnprocessable()
        ->assertJsonPath('code', 'cannot_follow_self');
});

it('unfollows a user', function (): void {
    $follower = User::factory()->create();
    $target = User::factory()->create();
    Follow::factory()->create([
        'follower_id' => $follower->id,
        'following_id' => $target->id,
    ]);

    $this->actingAs($follower)
        ->deleteJson('/api/v1/users/'.$target->id.'/follow')
        ->assertNoContent();

    $this->assertDatabaseMissing('follows', [
        'follower_id' => $follower->id,
        'following_id' => $target->id,
    ]);
});

it('lists followers and following', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['username' => 'ada', 'display_name' => 'Ada']);
    $fan = User::factory()->create();
    Profile::factory()->for($fan)->create(['username' => 'grace', 'display_name' => 'Grace']);
    Follow::factory()->create([
        'follower_id' => $fan->id,
        'following_id' => $user->id,
    ]);
    Follow::factory()->create([
        'follower_id' => $user->id,
        'following_id' => $fan->id,
    ]);

    $this->actingAs($user)
        ->getJson('/api/v1/users/'.$user->id.'/followers')
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.username', 'grace');

    $this->actingAs($user)
        ->getJson('/api/v1/users/'.$user->id.'/following')
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.username', 'grace');
});

it('returns social counts including challenge posts', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    VideoAnalysis::factory()->for($user)->public()->completed()->create();
    VideoAnalysis::factory()->for($user)->public()->completed()->create([
        'challenge_id' => Challenge::factory(),
    ]);
    $fan = User::factory()->create();
    Follow::factory()->create([
        'follower_id' => $fan->id,
        'following_id' => $user->id,
    ]);

    $this->actingAs($fan)
        ->getJson('/api/v1/users/'.$user->id.'/counts')
        ->assertSuccessful()
        ->assertJsonPath('data.posts', 2)
        ->assertJsonPath('data.followers', 1)
        ->assertJsonPath('data.following', 0);
});

it('limits connection lists to 80', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->getJson('/api/v1/users/'.$user->id.'/followers?limit=81')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['limit']);
});

it('requires authentication for follow routes', function (): void {
    $user = User::factory()->create();

    $this->postJson('/api/v1/users/'.$user->id.'/follow')->assertUnauthorized();
    $this->getJson('/api/v1/users/'.$user->id.'/followers')->assertUnauthorized();
});
