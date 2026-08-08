<?php

declare(strict_types=1);

use App\Enums\AuraTier;
use App\Enums\VideoAnalysisStatus;
use App\Models\Challenge;
use App\Models\ChallengeEntry;
use App\Models\ChallengeParticipant;
use App\Models\Profile;
use App\Models\User;
use App\Models\UserBlock;
use App\Models\VideoAnalysis;

it('lists only active and ended challenges ordered by ends_at', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();
    $ended = Challenge::factory()->ended()->create(['ends_at' => now()->subDay()]);
    $active = Challenge::factory()->create(['ends_at' => now()->addDays(2)]);
    Challenge::factory()->draft()->create(['created_by' => $viewer->id]);

    $this->actingAs($viewer)
        ->getJson('/api/v1/challenges')
        ->assertSuccessful()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.id', $ended->id)
        ->assertJsonPath('data.1.id', $active->id);
});

it('shows participation entry and submission flags', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $challenge = Challenge::factory()->create();
    ChallengeParticipant::factory()->create([
        'challenge_id' => $challenge->id,
        'user_id' => $user->id,
    ]);
    $analysis = VideoAnalysis::factory()->for($user)->public()->completed()->create([
        'challenge_id' => $challenge->id,
    ]);
    $entry = ChallengeEntry::factory()->create([
        'challenge_id' => $challenge->id,
        'user_id' => $user->id,
        'analysis_id' => $analysis->id,
        'score' => 210,
        'tier_id' => AuraTier::Epica,
    ]);

    $this->actingAs($user)
        ->getJson('/api/v1/challenges/'.$challenge->id)
        ->assertSuccessful()
        ->assertJsonPath('data.id', $challenge->id)
        ->assertJsonPath('data.my_participation', true)
        ->assertJsonPath('data.has_submission', true)
        ->assertJsonPath('data.my_entry.id', $entry->id)
        ->assertJsonPath('data.my_entry.analysis_id', $analysis->id)
        ->assertJsonPath('data.my_entry.score', 210)
        ->assertJsonPath('data.my_entry.tier_id', 'epica');
});

it('treats a queued analysis as a submission without an entry', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $challenge = Challenge::factory()->create();
    VideoAnalysis::factory()->for($user)->queued()->create([
        'challenge_id' => $challenge->id,
        'status' => VideoAnalysisStatus::Queued,
    ]);

    $this->actingAs($user)
        ->getJson('/api/v1/challenges/'.$challenge->id)
        ->assertSuccessful()
        ->assertJsonPath('data.my_participation', false)
        ->assertJsonPath('data.has_submission', true)
        ->assertJsonPath('data.my_entry', null);
});

it('joins a challenge and is idempotent', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $challenge = Challenge::factory()->create();

    $this->actingAs($user)
        ->postJson('/api/v1/challenges/'.$challenge->id.'/join')
        ->assertCreated()
        ->assertJsonPath('data.challenge_id', $challenge->id)
        ->assertJsonPath('data.user_id', $user->id);

    $this->actingAs($user)
        ->postJson('/api/v1/challenges/'.$challenge->id.'/join')
        ->assertCreated();

    expect(ChallengeParticipant::query()->where('challenge_id', $challenge->id)->where('user_id', $user->id)->count())->toBe(1);
});

it('rejects joining an ended challenge', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $challenge = Challenge::factory()->ended()->create();

    $this->actingAs($user)
        ->postJson('/api/v1/challenges/'.$challenge->id.'/join')
        ->assertUnprocessable()
        ->assertJsonPath('code', 'challenge_not_active');
});

it('returns not found for another users draft challenge', function (): void {
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();
    $challenge = Challenge::factory()->draft()->create(['created_by' => $owner->id]);

    $this->actingAs($viewer)
        ->getJson('/api/v1/challenges/'.$challenge->id)
        ->assertNotFound();

    $this->actingAs($viewer)
        ->postJson('/api/v1/challenges/'.$challenge->id.'/join')
        ->assertNotFound();
});

it('returns not found when the viewer is blocked against the creator', function (): void {
    $viewer = User::factory()->create();
    $creator = User::factory()->create();
    Profile::factory()->for($viewer)->create();
    UserBlock::factory()->create([
        'blocker_id' => $viewer->id,
        'blocked_id' => $creator->id,
    ]);
    $challenge = Challenge::factory()->create(['created_by' => $creator->id]);

    $this->actingAs($viewer)
        ->getJson('/api/v1/challenges/'.$challenge->id)
        ->assertNotFound();
});

it('requires authentication for challenge routes', function (): void {
    $challenge = Challenge::factory()->create();

    $this->getJson('/api/v1/challenges')->assertUnauthorized();
    $this->getJson('/api/v1/challenges/'.$challenge->id)->assertUnauthorized();
    $this->postJson('/api/v1/challenges/'.$challenge->id.'/join')->assertUnauthorized();
    $this->getJson('/api/v1/challenges/'.$challenge->id.'/leaderboard')->assertUnauthorized();
});

it('orders the leaderboard by score descending', function (): void {
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();
    $challenge = Challenge::factory()->create();
    $first = User::factory()->create();
    $second = User::factory()->create();
    Profile::factory()->for($first)->create(['username' => 'nova', 'display_name' => 'Nova', 'level' => 4]);
    Profile::factory()->for($second)->create(['username' => 'luna', 'display_name' => 'Luna', 'level' => 2]);
    $firstAnalysis = VideoAnalysis::factory()->for($first)->public()->completed()->create([
        'challenge_id' => $challenge->id,
        'thumbnail_sm_path' => 'thumbnails/'.$first->id.'/sm.jpg',
    ]);
    $secondAnalysis = VideoAnalysis::factory()->for($second)->public()->completed()->create([
        'challenge_id' => $challenge->id,
    ]);
    ChallengeEntry::factory()->create([
        'challenge_id' => $challenge->id,
        'user_id' => $second->id,
        'analysis_id' => $secondAnalysis->id,
        'score' => 90,
    ]);
    ChallengeEntry::factory()->create([
        'challenge_id' => $challenge->id,
        'user_id' => $first->id,
        'analysis_id' => $firstAnalysis->id,
        'score' => 240,
        'tier_id' => AuraTier::Lendaria,
    ]);

    $this->actingAs($viewer)
        ->getJson('/api/v1/challenges/'.$challenge->id.'/leaderboard?limit=10')
        ->assertSuccessful()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.rank', 1)
        ->assertJsonPath('data.0.user_id', $first->id)
        ->assertJsonPath('data.0.score', 240)
        ->assertJsonPath('data.0.username', 'nova')
        ->assertJsonPath('data.0.tier_id', 'lendaria')
        ->assertJsonPath('data.1.rank', 2)
        ->assertJsonPath('data.1.user_id', $second->id)
        ->assertJsonPath('data.1.score', 90);
});
