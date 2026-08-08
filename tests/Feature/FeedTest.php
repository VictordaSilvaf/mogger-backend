<?php

declare(strict_types=1);

use App\Models\Challenge;
use App\Models\Follow;
use App\Models\PostLike;
use App\Models\Profile;
use App\Models\User;
use App\Models\UserBlock;
use App\Models\VideoAnalysis;
use App\Models\VideoAnalysisResult;

it('lists public completed posts without challenge id', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();
    $author = User::factory()->create();
    Profile::factory()->for($author)->create(['username' => 'ada']);
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create();
    VideoAnalysisResult::factory()->for($post, 'analysis')->create(['score' => 200]);
    VideoAnalysis::factory()->for($author)->public()->completed()->create([
        'challenge_id' => Challenge::factory(),
    ]);
    VideoAnalysis::factory()->for($author)->completed()->create();
    VideoAnalysis::factory()->for($author)->public()->queued()->create();

    $this->actingAs($viewer)
        ->getJson('/api/v1/feed')
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $post->id)
        ->assertJsonPath('data.0.username', 'ada')
        ->assertJsonPath('data.0.score', 200)
        ->assertJsonPath('data.0.liked_by_me', false);
});

it('returns an empty following feed when the viewer follows nobody', function (): void {
    $viewer = User::factory()->create();
    $author = User::factory()->create();
    Profile::factory()->for($author)->create();
    VideoAnalysis::factory()->for($author)->public()->completed()->create();

    $this->actingAs($viewer)
        ->getJson('/api/v1/feed?mode=following')
        ->assertSuccessful()
        ->assertJsonCount(0, 'data');
});

it('lists only followed authors in following mode', function (): void {
    $viewer = User::factory()->create();
    $followed = User::factory()->create();
    $other = User::factory()->create();
    Profile::factory()->for($followed)->create();
    Profile::factory()->for($other)->create();
    Follow::factory()->create([
        'follower_id' => $viewer->id,
        'following_id' => $followed->id,
    ]);
    $mine = VideoAnalysis::factory()->for($followed)->public()->completed()->create();
    VideoAnalysis::factory()->for($other)->public()->completed()->create();

    $this->actingAs($viewer)
        ->getJson('/api/v1/feed?mode=following')
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $mine->id);
});

it('hides blocked authors from the feed', function (): void {
    $viewer = User::factory()->create();
    $blocked = User::factory()->create();
    Profile::factory()->for($blocked)->create();
    UserBlock::factory()->create([
        'blocker_id' => $viewer->id,
        'blocked_id' => $blocked->id,
    ]);
    VideoAnalysis::factory()->for($blocked)->public()->completed()->create();

    $this->actingAs($viewer)
        ->getJson('/api/v1/feed')
        ->assertSuccessful()
        ->assertJsonCount(0, 'data');
});

it('shows a public post with liked_by_me and a signed video url', function (): void {
    $viewer = User::factory()->create();
    $author = User::factory()->create();
    Profile::factory()->for($author)->create(['username' => 'ada']);
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create();
    VideoAnalysisResult::factory()->for($post, 'analysis')->create(['score' => 150]);
    PostLike::factory()->create([
        'analysis_id' => $post->id,
        'user_id' => $viewer->id,
    ]);

    $response = $this->actingAs($viewer)
        ->getJson('/api/v1/posts/'.$post->id)
        ->assertSuccessful()
        ->assertJsonPath('data.id', $post->id)
        ->assertJsonPath('data.liked_by_me', true)
        ->assertJsonPath('data.username', 'ada');

    expect($response->json('data.video_url'))->toBeString()->toContain((string) $post->storage_key);
});

it('returns forbidden when a third party views a private post', function (): void {
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    $post = VideoAnalysis::factory()->for($owner)->completed()->create();

    $this->actingAs($viewer)
        ->getJson('/api/v1/posts/'.$post->id)
        ->assertForbidden();
});

it('lets the owner see in-flight public posts on their grid', function (): void {
    $owner = User::factory()->create();
    Profile::factory()->for($owner)->create();
    $queued = VideoAnalysis::factory()->for($owner)->public()->queued()->create();
    $completed = VideoAnalysis::factory()->for($owner)->public()->completed()->create();
    VideoAnalysis::factory()->for($owner)->completed()->create();

    $ids = collect($this->actingAs($owner)
        ->getJson('/api/v1/users/'.$owner->id.'/posts')
        ->assertSuccessful()
        ->json('data'))->pluck('id');

    expect($ids)->toContain($queued->id, $completed->id)->toHaveCount(2);
});

it('lets others see only completed public posts on a grid', function (): void {
    $owner = User::factory()->create();
    Profile::factory()->for($owner)->create();
    $viewer = User::factory()->create();
    $completed = VideoAnalysis::factory()->for($owner)->public()->completed()->create();
    VideoAnalysis::factory()->for($owner)->public()->queued()->create();

    $this->actingAs($viewer)
        ->getJson('/api/v1/users/'.$owner->id.'/posts')
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $completed->id);
});

it('returns not found for a blocked user grid', function (): void {
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    UserBlock::factory()->create([
        'blocker_id' => $viewer->id,
        'blocked_id' => $owner->id,
    ]);

    $this->actingAs($viewer)
        ->getJson('/api/v1/users/'.$owner->id.'/posts')
        ->assertNotFound();
});
