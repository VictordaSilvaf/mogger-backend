<?php

declare(strict_types=1);

use App\Domain\Analysis\Events\AnalysisQueued;
use App\Enums\ProfileVisibility;
use App\Enums\SubscriptionTier;
use App\Enums\VideoAnalysisStatus;
use App\Models\Challenge;
use App\Models\Profile;
use App\Models\User;
use App\Models\VideoAnalysis;
use App\Models\VideoAnalysisResult;
use Illuminate\Support\Facades\Event;

it('creates an analysis with a presigned upload url', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->postJson('/api/v1/analyses', [
            'source' => 'camera',
            'duration_ms' => 8_000,
            'file_size_bytes' => 2_048_000,
            'content_type' => 'video/mp4',
            'file_name' => 'clip.mp4',
            'title' => 'My clip',
        ])
        ->assertCreated()
        ->assertJsonPath('data.analysis.status', 'pending_upload')
        ->assertJsonPath('data.analysis.source', 'camera')
        ->assertJsonPath('data.analysis.title', 'My clip')
        ->assertJsonPath('data.analysis.visibility', 'private')
        ->assertJsonPath('data.headers.Content-Type', 'video/mp4');

    $storageKey = $response->json('data.storage_key');
    $uploadUrl = $response->json('data.upload_url');

    expect($storageKey)->toBeString()->toStartWith('videos/'.$user->id.'/')
        ->and($storageKey)->toEndWith('.mp4')
        ->and($uploadUrl)->toBeString()->toContain((string) $storageKey)
        ->and($response->json('data.analysis.storage_key'))->toBe($storageKey);
});

it('uses a mov extension for quicktime uploads', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $storageKey = $this->actingAs($user)
        ->postJson('/api/v1/analyses', [
            'source' => 'gallery',
            'duration_ms' => 4_000,
            'file_size_bytes' => 1_024_000,
            'content_type' => 'video/quicktime',
            'file_name' => 'clip.MOV',
        ])
        ->assertCreated()
        ->assertJsonPath('data.analysis.source', 'gallery')
        ->json('data.storage_key');

    expect($storageKey)->toBeString()->toEndWith('.mov');
});

it('rejects invalid mime duration and size', function (array $payload, string $field): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $this->actingAs($user)
        ->postJson('/api/v1/analyses', array_merge([
            'source' => 'camera',
            'duration_ms' => 8_000,
            'file_size_bytes' => 2_048_000,
            'content_type' => 'video/mp4',
            'file_name' => 'clip.mp4',
        ], $payload))
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$field]);
})->with([
    'bad mime' => [['content_type' => 'video/webm'], 'content_type'],
    'duration too long' => [['duration_ms' => 60_001], 'duration_ms'],
    'duration zero' => [['duration_ms' => 0], 'duration_ms'],
    'file too big' => [['file_size_bytes' => 50 * 1024 * 1024 + 1], 'file_size_bytes'],
]);

it('returns not found when creating an analysis without a profile', function (): void {
    $this->actingAs(User::factory()->create())
        ->postJson('/api/v1/analyses', [
            'source' => 'camera',
            'duration_ms' => 8_000,
            'file_size_bytes' => 2_048_000,
            'content_type' => 'video/mp4',
            'file_name' => 'clip.mp4',
        ])
        ->assertNotFound();
});

it('rejects a second challenge slot for queued or completed analyses', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->subscribed(SubscriptionTier::Ascendente)->create();
    $challenge = Challenge::factory()->create();
    $challengeId = $challenge->id;
    VideoAnalysis::factory()->for($user)->create([
        'challenge_id' => $challengeId,
        'status' => VideoAnalysisStatus::Queued,
        'visibility' => ProfileVisibility::Public,
    ]);

    $this->actingAs($user)
        ->postJson('/api/v1/analyses', [
            'source' => 'camera',
            'duration_ms' => 8_000,
            'file_size_bytes' => 2_048_000,
            'content_type' => 'video/mp4',
            'file_name' => 'clip.mp4',
            'challenge_id' => $challengeId,
        ])
        ->assertForbidden()
        ->assertJsonPath('code', 'challenge_entry_exists')
        ->assertJsonPath('challenge_id', $challengeId);
});

it('forces public visibility when a challenge id is present', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $challenge = Challenge::factory()->create();

    $this->actingAs($user)
        ->postJson('/api/v1/analyses', [
            'source' => 'camera',
            'duration_ms' => 8_000,
            'file_size_bytes' => 2_048_000,
            'content_type' => 'video/mp4',
            'file_name' => 'clip.mp4',
            'visibility' => 'private',
            'challenge_id' => $challenge->id,
        ])
        ->assertCreated()
        ->assertJsonPath('data.analysis.visibility', 'public');
});

it('confirms an upload for the owner and dispatches analysis queued', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $analysis = VideoAnalysis::factory()->for($user)->create([
        'status' => VideoAnalysisStatus::PendingUpload,
        'visibility' => ProfileVisibility::Public,
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
    ]);
    Event::fake([AnalysisQueued::class]);

    $this->actingAs($user)
        ->postJson('/api/v1/analyses/'.$analysis->id.'/confirm-upload')
        ->assertSuccessful()
        ->assertJsonPath('data.status', 'queued');

    expect($analysis->refresh()->posted_at)->not->toBeNull();
    Event::assertDispatched(AnalysisQueued::class);
});

it('returns forbidden when another user confirms an upload', function (): void {
    $owner = User::factory()->create();
    Profile::factory()->for($owner)->create();
    $analysis = VideoAnalysis::factory()->for($owner)->create([
        'status' => VideoAnalysisStatus::PendingUpload,
    ]);
    $stranger = User::factory()->create();
    Profile::factory()->for($stranger)->create();

    $this->actingAs($stranger)
        ->postJson('/api/v1/analyses/'.$analysis->id.'/confirm-upload')
        ->assertForbidden();
});

it('is idempotent when confirming an already queued analysis', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $analysis = VideoAnalysis::factory()->for($user)->queued()->create();
    Event::fake([AnalysisQueued::class]);

    $this->actingAs($user)
        ->postJson('/api/v1/analyses/'.$analysis->id.'/confirm-upload')
        ->assertSuccessful()
        ->assertJsonPath('data.status', 'queued');

    Event::assertNotDispatched(AnalysisQueued::class);
});

it('presigns thumbnail uploads for the owner', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $analysis = VideoAnalysis::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->postJson('/api/v1/analyses/'.$analysis->id.'/thumbnails', [
            'content_type' => 'image/webp',
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.sm.headers.Content-Type', 'image/webp')
        ->assertJsonPath('data.md.headers.Content-Type', 'image/webp')
        ->assertJsonPath('data.lg.headers.Content-Type', 'image/webp');

    expect($response->json('data.sm.storage_key'))->toBe('thumbnails/'.$user->id.'/'.$analysis->id.'/sm.jpg')
        ->and($analysis->refresh()->thumbnail_sm_path)->toEndWith('/sm.jpg');
});

it('lets the owner view any status and lists own analyses', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $pending = VideoAnalysis::factory()->for($user)->create();
    $completed = VideoAnalysis::factory()->for($user)->completed()->create();

    $this->actingAs($user)
        ->getJson('/api/v1/analyses/'.$pending->id)
        ->assertSuccessful()
        ->assertJsonPath('data.status', 'pending_upload');

    $this->actingAs($user)
        ->getJson('/api/v1/me/analyses')
        ->assertSuccessful()
        ->assertJsonCount(2, 'data');

    expect(collect($this->actingAs($user)->getJson('/api/v1/me/analyses')->json('data'))->pluck('id')->all())
        ->toContain($pending->id, $completed->id);
});

it('allows others to view a public completed analysis', function (): void {
    $owner = User::factory()->create();
    Profile::factory()->for($owner)->create();
    $analysis = VideoAnalysis::factory()->for($owner)->public()->completed()->create();
    VideoAnalysisResult::factory()->for($analysis, 'analysis')->create([
        'score' => 180,
    ]);
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();

    $this->actingAs($viewer)
        ->getJson('/api/v1/analyses/'.$analysis->id)
        ->assertSuccessful()
        ->assertJsonPath('data.status', 'completed')
        ->assertJsonPath('data.result.score', 180);

    $this->actingAs($viewer)
        ->getJson('/api/v1/analyses/'.$analysis->id.'/result')
        ->assertSuccessful()
        ->assertJsonPath('data.score', 180);
});

it('returns forbidden when a third party views a private analysis', function (): void {
    $owner = User::factory()->create();
    Profile::factory()->for($owner)->create();
    $analysis = VideoAnalysis::factory()->for($owner)->completed()->create();
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();

    $this->actingAs($viewer)
        ->getJson('/api/v1/analyses/'.$analysis->id)
        ->assertForbidden();

    $this->actingAs($viewer)
        ->getJson('/api/v1/analyses/'.$analysis->id.'/result')
        ->assertForbidden();
});

it('returns not found when the result does not exist', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $analysis = VideoAnalysis::factory()->for($user)->queued()->create();

    $this->actingAs($user)
        ->getJson('/api/v1/analyses/'.$analysis->id.'/result')
        ->assertNotFound();
});

it('requires authentication for analysis routes', function (): void {
    $analysis = VideoAnalysis::factory()->create();

    $this->postJson('/api/v1/analyses', [])->assertUnauthorized();
    $this->getJson('/api/v1/analyses/'.$analysis->id)->assertUnauthorized();
    $this->getJson('/api/v1/me/analyses')->assertUnauthorized();
});
