<?php

declare(strict_types=1);

use App\Enums\SocialNotificationType;
use App\Models\Profile;
use App\Models\SocialNotification;
use App\Models\User;
use App\Models\VideoAnalysis;

it('creates an inbox row when a user is followed', function (): void {
    $follower = User::factory()->create();
    Profile::factory()->for($follower)->create(['display_name' => 'Grace']);
    $target = User::factory()->create();
    Profile::factory()->for($target)->create();

    $this->actingAs($follower)
        ->postJson('/api/v1/users/'.$target->id.'/follow')
        ->assertCreated();

    $this->actingAs($target)
        ->getJson('/api/v1/me/notifications')
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.type', 'follow')
        ->assertJsonPath('data.0.actor.display_name', 'Grace');
});

it('does not notify when liking your own post', function (): void {
    $owner = User::factory()->create();
    Profile::factory()->for($owner)->create();
    $post = VideoAnalysis::factory()->for($owner)->public()->completed()->create();

    $this->actingAs($owner)
        ->postJson('/api/v1/posts/'.$post->id.'/likes')
        ->assertSuccessful();

    expect(SocialNotification::query()->count())->toBe(0);
});

it('notifies the post owner when someone comments', function (): void {
    $author = User::factory()->create();
    Profile::factory()->for($author)->create();
    $commenter = User::factory()->create();
    Profile::factory()->for($commenter)->create();
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create();

    $this->actingAs($commenter)
        ->postJson('/api/v1/posts/'.$post->id.'/comments', [
            'body' => 'Fire',
        ])
        ->assertCreated();

    expect(SocialNotification::query()->where('recipient_id', $author->id)->where('type', SocialNotificationType::Comment)->count())->toBe(1);
});

it('marks all notifications as read', function (): void {
    $user = User::factory()->create();
    $actor = User::factory()->create();
    Profile::factory()->for($actor)->create();
    SocialNotification::factory()->create([
        'recipient_id' => $user->id,
        'actor_id' => $actor->id,
        'read_at' => null,
    ]);
    SocialNotification::factory()->create([
        'recipient_id' => $user->id,
        'actor_id' => $actor->id,
        'read_at' => null,
    ]);

    $this->actingAs($user)
        ->postJson('/api/v1/me/notifications/read')
        ->assertSuccessful()
        ->assertJsonPath('data.updated', 2);

    expect(SocialNotification::query()->where('recipient_id', $user->id)->whereNull('read_at')->count())->toBe(0);
});
