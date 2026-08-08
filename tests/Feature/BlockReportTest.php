<?php

declare(strict_types=1);

use App\Models\Profile;
use App\Models\User;
use App\Models\UserBlock;
use App\Models\VideoAnalysis;

it('blocks a user and hides them from search and profile', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();
    $target = User::factory()->create();
    Profile::factory()->for($target)->create([
        'username' => 'blockedada',
        'display_name' => 'Blocked Ada',
        'is_public_profile' => true,
    ]);

    $this->actingAs($viewer)
        ->postJson('/api/v1/users/'.$target->id.'/block')
        ->assertCreated()
        ->assertJsonPath('data.blocked_id', $target->id);

    $this->actingAs($viewer)
        ->getJson('/api/v1/users/search?q=blockedada')
        ->assertSuccessful()
        ->assertJsonCount(0, 'data');

    $this->actingAs($viewer)
        ->getJson('/api/v1/users/blockedada')
        ->assertNotFound();
});

it('hides blocked authors from the feed', function (): void {
    $viewer = User::factory()->create();
    $target = User::factory()->create();
    Profile::factory()->for($target)->create();
    VideoAnalysis::factory()->for($target)->public()->completed()->create();

    $this->actingAs($viewer)
        ->postJson('/api/v1/users/'.$target->id.'/block')
        ->assertCreated();

    $this->actingAs($viewer)
        ->getJson('/api/v1/feed')
        ->assertSuccessful()
        ->assertJsonCount(0, 'data');
});

it('unblocks a user', function (): void {
    $viewer = User::factory()->create();
    $target = User::factory()->create();
    UserBlock::factory()->create([
        'blocker_id' => $viewer->id,
        'blocked_id' => $target->id,
    ]);

    $this->actingAs($viewer)
        ->deleteJson('/api/v1/users/'.$target->id.'/block')
        ->assertNoContent();

    $this->assertDatabaseMissing('user_blocks', [
        'blocker_id' => $viewer->id,
        'blocked_id' => $target->id,
    ]);
});

it('rejects blocking yourself', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson('/api/v1/users/'.$user->id.'/block')
        ->assertUnprocessable()
        ->assertJsonPath('code', 'cannot_block_self');
});

it('creates a content report', function (): void {
    $reporter = User::factory()->create();
    $target = User::factory()->create();

    $this->actingAs($reporter)
        ->postJson('/api/v1/reports', [
            'reported_user_id' => $target->id,
            'reason' => 'Spam ou golpe',
        ])
        ->assertCreated()
        ->assertJsonPath('data.reason', 'Spam ou golpe');
});

it('validates report payloads', function (): void {
    $reporter = User::factory()->create();

    $this->actingAs($reporter)
        ->postJson('/api/v1/reports', [
            'reason' => 'ok',
        ])
        ->assertUnprocessable();

    $this->actingAs($reporter)
        ->postJson('/api/v1/reports', [
            'reported_user_id' => fake()->uuid(),
            'reason' => 'ab',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['reason']);
});
