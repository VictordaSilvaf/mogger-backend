<?php

declare(strict_types=1);

use App\Models\PostComment;
use App\Models\Profile;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\Event;

it('likes and unlikes a public post', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();
    $author = User::factory()->create();
    Profile::factory()->for($author)->create();
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create();
    Event::fake([App\Domain\Social\Events\PostLiked::class]);

    $this->actingAs($viewer)
        ->postJson('/api/v1/posts/'.$post->id.'/likes')
        ->assertSuccessful()
        ->assertJsonPath('data.liked', true)
        ->assertJsonPath('data.like_count', 1);

    Event::assertDispatched(App\Domain\Social\Events\PostLiked::class);

    $this->actingAs($viewer)
        ->deleteJson('/api/v1/posts/'.$post->id.'/likes')
        ->assertSuccessful()
        ->assertJsonPath('data.liked', false)
        ->assertJsonPath('data.like_count', 0);
});

it('returns forbidden when liking a private third-party post', function (): void {
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    $post = VideoAnalysis::factory()->for($owner)->completed()->create();

    $this->actingAs($viewer)
        ->postJson('/api/v1/posts/'.$post->id.'/likes')
        ->assertForbidden();
});

it('creates a comment and optional reply', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create(['username' => 'grace']);
    $author = User::factory()->create();
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create();
    Event::fake([App\Domain\Social\Events\CommentCreated::class]);

    $parentId = $this->actingAs($viewer)
        ->postJson('/api/v1/posts/'.$post->id.'/comments', [
            'body' => 'Nice aura',
        ])
        ->assertCreated()
        ->assertJsonPath('data.body', 'Nice aura')
        ->assertJsonPath('data.username', 'grace')
        ->json('data.id');

    $this->actingAs($viewer)
        ->postJson('/api/v1/posts/'.$post->id.'/comments', [
            'body' => 'Reply',
            'parent_id' => $parentId,
        ])
        ->assertCreated()
        ->assertJsonPath('data.parent_id', $parentId);

    expect($post->refresh()->comment_count)->toBe(2);
    Event::assertDispatched(App\Domain\Social\Events\CommentCreated::class);
});

it('validates comment length', function (): void {
    $viewer = User::factory()->create();
    $author = User::factory()->create();
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create();

    $this->actingAs($viewer)
        ->postJson('/api/v1/posts/'.$post->id.'/comments', [
            'body' => '',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['body']);

    $this->actingAs($viewer)
        ->postJson('/api/v1/posts/'.$post->id.'/comments', [
            'body' => str_repeat('a', 501),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['body']);
});

it('lets the author soft delete a comment', function (): void {
    $author = User::factory()->create();
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create(['comment_count' => 1]);
    $comment = PostComment::factory()->for($post, 'analysis')->for($author)->create();

    $this->actingAs($author)
        ->deleteJson('/api/v1/comments/'.$comment->id)
        ->assertNoContent();

    expect(PostComment::query()->find($comment->id))->toBeNull()
        ->and($post->refresh()->comment_count)->toBe(0);
});

it('forbids deleting another users comment', function (): void {
    $author = User::factory()->create();
    $viewer = User::factory()->create();
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create();
    $comment = PostComment::factory()->for($post, 'analysis')->for($author)->create();

    $this->actingAs($viewer)
        ->deleteJson('/api/v1/comments/'.$comment->id)
        ->assertForbidden();
});

it('likes a comment', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();
    $author = User::factory()->create();
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create();
    $comment = PostComment::factory()->for($post, 'analysis')->for($author)->create();
    Event::fake([App\Domain\Social\Events\CommentLiked::class]);

    $this->actingAs($viewer)
        ->postJson('/api/v1/comments/'.$comment->id.'/likes')
        ->assertSuccessful()
        ->assertJsonPath('data.like_count', 1);

    Event::assertDispatched(App\Domain\Social\Events\CommentLiked::class);

    $this->actingAs($viewer)
        ->deleteJson('/api/v1/comments/'.$comment->id.'/likes')
        ->assertSuccessful()
        ->assertJsonPath('data.like_count', 0);
});

it('returns not found when liking a deleted comment', function (): void {
    $viewer = User::factory()->create();
    $author = User::factory()->create();
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create();
    $comment = PostComment::factory()->for($post, 'analysis')->for($author)->create();
    $comment->delete();

    $this->actingAs($viewer)
        ->postJson('/api/v1/comments/'.$comment->id.'/likes')
        ->assertNotFound();
});

it('lists comments without soft-deleted ones', function (): void {
    $viewer = User::factory()->create();
    $author = User::factory()->create();
    Profile::factory()->for($author)->create();
    $post = VideoAnalysis::factory()->for($author)->public()->completed()->create();
    PostComment::factory()->for($post, 'analysis')->for($author)->create(['body' => 'Visible']);
    PostComment::factory()->for($post, 'analysis')->for($author)->create(['body' => 'Gone'])->delete();

    $this->actingAs($viewer)
        ->getJson('/api/v1/posts/'.$post->id.'/comments')
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.body', 'Visible');
});
