<?php

declare(strict_types=1);

use App\Domain\Analysis\Contracts\ComputesAura;
use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Jobs\ProcessAuraAnalysisJob;
use App\Models\Challenge;
use App\Models\Profile;
use App\Models\User;
use App\Models\VideoAnalysis;
use App\Models\VideoAnalysisResult;
use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use RuntimeException;

it('completes a confirmed analysis and awards xp', function (): void {
    $user = User::factory()->create();
    $profile = Profile::factory()->for($user)->create([
        'xp' => 0,
        'level' => 1,
        'total_aura' => 0,
        'measurements' => 0,
        'streak_days' => 0,
        'last_measure_date' => null,
    ]);
    $analysis = VideoAnalysis::factory()->for($user)->create([
        'status' => VideoAnalysisStatus::PendingUpload,
        'visibility' => ProfileVisibility::Private,
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
    ]);

    $this->actingAs($user)
        ->postJson('/api/v1/analyses/'.$analysis->id.'/confirm-upload')
        ->assertSuccessful();

    $analysis->refresh();
    $profile->refresh();
    $result = VideoAnalysisResult::query()->where('analysis_id', $analysis->id)->first();

    expect($analysis->status)->toBe(VideoAnalysisStatus::Completed)
        ->and($analysis->completed_at)->not->toBeNull()
        ->and($result)->not->toBeNull()
        ->and($result?->score)->toBeGreaterThan(0)
        ->and($profile->measurements)->toBe(1)
        ->and($profile->total_aura)->toBe($result?->score)
        ->and($profile->xp)->toBe(25 + (int) round(($result?->score ?? 0) / 20))
        ->and($profile->level)->toBe(1)
        ->and($profile->streak_days)->toBe(1)
        ->and($profile->last_measure_date?->toDateString())->toBe(now()->toDateString())
        ->and($profile->best_tier_id)->not->toBeNull()
        ->and($analysis->events()->where('step', 'processing_started')->exists())->toBeTrue()
        ->and($analysis->events()->where('step', 'compute_metrics')->exists())->toBeTrue();
});

it('awards public and challenge bonuses', function (): void {
    $user = User::factory()->create();
    $profile = Profile::factory()->for($user)->create();
    $challenge = Challenge::factory()->create();
    $analysis = VideoAnalysis::factory()->for($user)->queued()->create([
        'visibility' => ProfileVisibility::Public,
        'challenge_id' => $challenge->id,
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
    ]);

    ProcessAuraAnalysisJob::dispatchSync($analysis);

    $result = VideoAnalysisResult::query()->where('analysis_id', $analysis->id)->firstOrFail();
    $profile->refresh();

    expect($profile->xp)->toBe(25 + (int) round($result->score / 20) + 15 + 20)
        ->and($analysis->refresh()->posted_at)->not->toBeNull();
});

it('is idempotent when the job cannot claim a queued row', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $analysis = VideoAnalysis::factory()->for($user)->queued()->create();

    ProcessAuraAnalysisJob::dispatchSync($analysis);
    ProcessAuraAnalysisJob::dispatchSync($analysis->refresh());

    expect($analysis->refresh()->status)->toBe(VideoAnalysisStatus::Completed)
        ->and(VideoAnalysisResult::query()->where('analysis_id', $analysis->id)->count())->toBe(1);
});

it('marks the analysis as failed when the stub explodes', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $analysis = VideoAnalysis::factory()->for($user)->queued()->create();

    $this->mock(ComputesAura::class, function (MockInterface $mock): void {
        $mock->shouldReceive('__invoke')->andThrow(new RuntimeException('stub exploded'));
    });

    Event::fake([App\Domain\Analysis\Events\AnalysisFailed::class]);

    expect(fn () => ProcessAuraAnalysisJob::dispatchSync($analysis))
        ->toThrow(RuntimeException::class, 'stub exploded');

    expect($analysis->refresh()->status)->toBe(VideoAnalysisStatus::Failed)
        ->and($analysis->error_message)->toBe('stub exploded');

    Event::assertDispatched(App\Domain\Analysis\Events\AnalysisFailed::class);
});
