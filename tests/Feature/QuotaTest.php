<?php

declare(strict_types=1);

use App\Enums\SubscriptionTier;
use App\Enums\VideoAnalysisStatus;
use App\Models\Profile;
use App\Models\User;
use App\Models\VideoAnalysis;

it('returns quota usage for the authenticated profile', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $this->actingAs($user)
        ->getJson('/api/v1/me/quota')
        ->assertSuccessful()
        ->assertJsonPath('tier', 'free')
        ->assertJsonPath('dailyUsed', 0)
        ->assertJsonPath('monthlyUsed', 0)
        ->assertJsonPath('dailyLimit', 1)
        ->assertJsonPath('monthlyLimit', 5)
        ->assertJsonPath('dailyRemaining', 1)
        ->assertJsonPath('monthlyRemaining', 5)
        ->assertJsonPath('priority', 0);
});

it('returns not found when the user has no profile', function (): void {
    $this->actingAs(User::factory()->create())
        ->getJson('/api/v1/me/quota')
        ->assertNotFound();
});

it('rejects a second free analysis on the same utc day', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    VideoAnalysis::factory()->for($user)->create([
        'status' => VideoAnalysisStatus::Completed,
    ]);

    $this->actingAs($user)
        ->postJson('/api/v1/analyses', validAnalysisPayload())
        ->assertForbidden()
        ->assertJsonPath('code', 'quota_exceeded')
        ->assertJsonPath('tier', 'free')
        ->assertJsonPath('dailyUsed', 1)
        ->assertJsonPath('monthlyUsed', 1)
        ->assertJsonPath('dailyLimit', 1)
        ->assertJsonPath('monthlyLimit', 5);
});

it('treats an expired subscription as free for quota', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->expiredSubscription(SubscriptionTier::Ascendente)->create();
    VideoAnalysis::factory()->for($user)->create([
        'status' => VideoAnalysisStatus::Queued,
    ]);

    $this->actingAs($user)
        ->postJson('/api/v1/analyses', validAnalysisPayload())
        ->assertForbidden()
        ->assertJsonPath('code', 'quota_exceeded')
        ->assertJsonPath('tier', 'free');
});

it('allows a subscribed user to create more than one analysis per day', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->subscribed(SubscriptionTier::Ascendente)->create();
    VideoAnalysis::factory()->for($user)->create([
        'status' => VideoAnalysisStatus::Completed,
    ]);

    $this->actingAs($user)
        ->postJson('/api/v1/analyses', validAnalysisPayload())
        ->assertCreated()
        ->assertJsonPath('data.analysis.priority', 10);
});

it('does not count pending upload or failed analyses toward quota', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    VideoAnalysis::factory()->for($user)->create([
        'status' => VideoAnalysisStatus::PendingUpload,
    ]);
    VideoAnalysis::factory()->for($user)->failed()->create();

    $this->actingAs($user)
        ->postJson('/api/v1/analyses', validAnalysisPayload())
        ->assertCreated();
});

it('requires authentication for quota', function (): void {
    $this->getJson('/api/v1/me/quota')->assertUnauthorized();
});

/**
 * @return array{source: string, duration_ms: int, file_size_bytes: int, content_type: string, file_name: string}
 */
function validAnalysisPayload(): array
{
    return [
        'source' => 'camera',
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
        'content_type' => 'video/mp4',
        'file_name' => 'clip.mp4',
    ];
}
