<?php

declare(strict_types=1);

use App\Domain\Analysis\Contracts\ComputesAura;
use App\Enums\AuraTier;
use App\Enums\ChallengeStatus;
use App\Enums\ChallengeType;
use App\Enums\ProfileVisibility;
use App\Enums\SocialNotificationType;
use App\Enums\VideoAnalysisStatus;
use App\Jobs\ProcessAuraAnalysisJob;
use App\Models\Challenge;
use App\Models\ChallengeParticipant;
use App\Models\Profile;
use App\Models\SocialNotification;
use App\Models\User;
use App\Models\UserBlock;
use App\Models\VideoAnalysis;
use App\Models\VideoAnalysisResult;
use Mockery\MockInterface;

it('creates a duel and joins the creator', function (): void {
    $creator = User::factory()->create();
    Profile::factory()->for($creator)->create(['display_name' => 'Ada']);
    $opponent = User::factory()->create();
    Profile::factory()->for($opponent)->create(['display_name' => 'Grace']);
    $analysis = VideoAnalysis::factory()->for($opponent)->public()->completed()->create();
    VideoAnalysisResult::factory()->for($analysis, 'analysis')->create(['score' => 180]);

    $this->actingAs($creator)
        ->postJson('/api/v1/duels', [
            'opponent_user_id' => $opponent->id,
            'opponent_analysis_id' => $analysis->id,
        ])
        ->assertCreated()
        ->assertJsonPath('data.type', 'duel')
        ->assertJsonPath('data.status', 'active')
        ->assertJsonPath('data.reward_xp', 75)
        ->assertJsonPath('data.created_by', $creator->id)
        ->assertJsonPath('data.opponent_user_id', $opponent->id)
        ->assertJsonPath('data.opponent_analysis_id', $analysis->id)
        ->assertJsonPath('data.rules.target_score', 180)
        ->assertJsonPath('data.rules.scoring', 'beat_score');

    $duel = Challenge::query()->where('type', ChallengeType::Duel)->first();

    expect($duel)->not->toBeNull()
        ->and(ChallengeParticipant::query()->where('challenge_id', $duel?->id)->where('user_id', $creator->id)->exists())->toBeTrue()
        ->and(SocialNotification::query()->where('recipient_id', $opponent->id)->where('type', SocialNotificationType::Duel)->count())->toBe(1);
});

it('rejects dueling yourself', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $analysis = VideoAnalysis::factory()->for($user)->public()->completed()->create();
    VideoAnalysisResult::factory()->for($analysis, 'analysis')->create();

    $this->actingAs($user)
        ->postJson('/api/v1/duels', [
            'opponent_user_id' => $user->id,
            'opponent_analysis_id' => $analysis->id,
        ])
        ->assertUnprocessable()
        ->assertJsonPath('code', 'cannot_duel_self');
});

it('returns forbidden when the opponent analysis is private or not theirs', function (): void {
    $creator = User::factory()->create();
    Profile::factory()->for($creator)->create();
    $opponent = User::factory()->create();
    Profile::factory()->for($opponent)->create();
    $stranger = User::factory()->create();
    $private = VideoAnalysis::factory()->for($opponent)->completed()->create();
    VideoAnalysisResult::factory()->for($private, 'analysis')->create();
    $foreign = VideoAnalysis::factory()->for($stranger)->public()->completed()->create();
    VideoAnalysisResult::factory()->for($foreign, 'analysis')->create();

    $this->actingAs($creator)
        ->postJson('/api/v1/duels', [
            'opponent_user_id' => $opponent->id,
            'opponent_analysis_id' => $private->id,
        ])
        ->assertForbidden();

    $this->actingAs($creator)
        ->postJson('/api/v1/duels', [
            'opponent_user_id' => $opponent->id,
            'opponent_analysis_id' => $foreign->id,
        ])
        ->assertForbidden();
});

it('returns not found when the opponent is blocked', function (): void {
    $creator = User::factory()->create();
    Profile::factory()->for($creator)->create();
    $opponent = User::factory()->create();
    Profile::factory()->for($opponent)->create();
    UserBlock::factory()->create([
        'blocker_id' => $creator->id,
        'blocked_id' => $opponent->id,
    ]);
    $analysis = VideoAnalysis::factory()->for($opponent)->public()->completed()->create();
    VideoAnalysisResult::factory()->for($analysis, 'analysis')->create();

    $this->actingAs($creator)
        ->postJson('/api/v1/duels', [
            'opponent_user_id' => $opponent->id,
            'opponent_analysis_id' => $analysis->id,
        ])
        ->assertNotFound();
});

it('ends the duel and notifies the opponent when the score beats the target', function (): void {
    $creator = User::factory()->create();
    Profile::factory()->for($creator)->create(['display_name' => 'Ada']);
    $opponent = User::factory()->create();
    Profile::factory()->for($opponent)->create();
    $target = VideoAnalysis::factory()->for($opponent)->public()->completed()->create();
    VideoAnalysisResult::factory()->for($target, 'analysis')->create(['score' => 100]);

    $this->actingAs($creator)
        ->postJson('/api/v1/duels', [
            'opponent_user_id' => $opponent->id,
            'opponent_analysis_id' => $target->id,
        ])
        ->assertCreated();

    $duel = Challenge::query()->where('type', ChallengeType::Duel)->firstOrFail();
    $submission = VideoAnalysis::factory()->for($creator)->queued()->create([
        'challenge_id' => $duel->id,
        'visibility' => ProfileVisibility::Public,
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
    ]);

    $this->mock(ComputesAura::class, function (MockInterface $mock): void {
        $mock->shouldReceive('__invoke')->andReturn([
            'tier' => AuraTier::Epica,
            'score' => 150,
            'metrics' => ['stub' => true],
            'steps' => [['name' => 'compute_metrics', 'detail' => ['stub' => true]]],
        ]);
    });

    ProcessAuraAnalysisJob::dispatchSync($submission);

    expect($duel->refresh()->status)->toBe(ChallengeStatus::Ended)
        ->and(SocialNotification::query()
            ->where('recipient_id', $opponent->id)
            ->where('type', SocialNotificationType::DuelEnded)
            ->count())->toBe(1);
});

it('keeps the duel active when the score does not beat the target', function (): void {
    $creator = User::factory()->create();
    Profile::factory()->for($creator)->create();
    $opponent = User::factory()->create();
    Profile::factory()->for($opponent)->create();
    $duel = Challenge::factory()->duel()->create([
        'created_by' => $creator->id,
        'opponent_user_id' => $opponent->id,
        'rules' => [
            'target_score' => 200,
            'scoring' => 'beat_score',
        ],
    ]);
    $submission = VideoAnalysis::factory()->for($creator)->queued()->create([
        'challenge_id' => $duel->id,
        'visibility' => ProfileVisibility::Public,
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
        'status' => VideoAnalysisStatus::Queued,
    ]);

    $this->mock(ComputesAura::class, function (MockInterface $mock): void {
        $mock->shouldReceive('__invoke')->andReturn([
            'tier' => AuraTier::Rara,
            'score' => 200,
            'metrics' => ['stub' => true],
            'steps' => [['name' => 'compute_metrics', 'detail' => ['stub' => true]]],
        ]);
    });

    ProcessAuraAnalysisJob::dispatchSync($submission);

    expect($duel->refresh()->status)->toBe(ChallengeStatus::Active);
});

it('requires authentication to create a duel', function (): void {
    $this->postJson('/api/v1/duels', [])->assertUnauthorized();
});
