<?php

declare(strict_types=1);

use App\Enums\SubscriptionTier;
use App\Models\Challenge;
use App\Models\ChallengeEntry;
use App\Models\ChallengeParticipant;
use App\Models\Profile;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Support\Str;

it('records a leaderboard entry after joining creating and confirming an analysis', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $challenge = Challenge::factory()->create();

    $this->actingAs($user)
        ->postJson('/api/v1/challenges/'.$challenge->id.'/join')
        ->assertCreated();

    $created = $this->actingAs($user)
        ->postJson('/api/v1/analyses', [
            'source' => 'camera',
            'duration_ms' => 8_000,
            'file_size_bytes' => 2_048_000,
            'content_type' => 'video/mp4',
            'file_name' => 'clip.mp4',
            'challenge_id' => $challenge->id,
        ])
        ->assertCreated();

    $analysisId = $created->json('data.analysis.id');
    expect($analysisId)->toBeString()
        ->and(ChallengeParticipant::query()->where('challenge_id', $challenge->id)->where('user_id', $user->id)->exists())->toBeTrue();

    $this->actingAs($user)
        ->postJson('/api/v1/analyses/'.$analysisId.'/confirm-upload')
        ->assertSuccessful();

    $entry = ChallengeEntry::query()
        ->where('challenge_id', $challenge->id)
        ->where('user_id', $user->id)
        ->first();

    expect($entry)->not->toBeNull()
        ->and($entry?->analysis_id)->toBe($analysisId);

    $this->actingAs($user)
        ->getJson('/api/v1/challenges/'.$challenge->id.'/leaderboard')
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.user_id', $user->id)
        ->assertJsonPath('data.0.analysis_id', $analysisId)
        ->assertJsonPath('data.0.rank', 1);
});

it('rejects a second analysis for the same challenge', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->subscribed(SubscriptionTier::Ascendente)->create();
    $challenge = Challenge::factory()->create();
    VideoAnalysis::factory()->for($user)->queued()->create([
        'challenge_id' => $challenge->id,
    ]);

    $this->actingAs($user)
        ->postJson('/api/v1/analyses', [
            'source' => 'camera',
            'duration_ms' => 8_000,
            'file_size_bytes' => 2_048_000,
            'content_type' => 'video/mp4',
            'file_name' => 'clip.mp4',
            'challenge_id' => $challenge->id,
        ])
        ->assertForbidden()
        ->assertJsonPath('code', 'challenge_entry_exists')
        ->assertJsonPath('challenge_id', $challenge->id);
});

it('returns not found when the challenge does not exist', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $this->actingAs($user)
        ->postJson('/api/v1/analyses', [
            'source' => 'camera',
            'duration_ms' => 8_000,
            'file_size_bytes' => 2_048_000,
            'content_type' => 'video/mp4',
            'file_name' => 'clip.mp4',
            'challenge_id' => (string) Str::uuid(),
        ])
        ->assertNotFound();
});
