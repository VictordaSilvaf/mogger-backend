<?php

declare(strict_types=1);

use App\Models\Challenge;
use App\Models\User;
use App\Models\UserBlock;
use App\Policies\ChallengePolicy;

it('allows viewing active and ended challenges', function (): void {
    $policy = app(ChallengePolicy::class);
    $viewer = User::factory()->create();
    $active = Challenge::factory()->create();
    $ended = Challenge::factory()->ended()->create();

    expect($policy->view($viewer, $active))->toBeTrue()
        ->and($policy->join($viewer, $active))->toBeTrue()
        ->and($policy->view($viewer, $ended))->toBeTrue()
        ->and($policy->join($viewer, $ended))->toBeFalse();
});

it('allows the creator to view their draft but not join it', function (): void {
    $policy = app(ChallengePolicy::class);
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $draft = Challenge::factory()->draft()->create(['created_by' => $owner->id]);

    expect($policy->view($owner, $draft))->toBeTrue()
        ->and($policy->join($owner, $draft))->toBeFalse()
        ->and($policy->view($stranger, $draft))->toBeFalse();
});

it('denies viewing when the viewer is blocked against the opponent', function (): void {
    $policy = app(ChallengePolicy::class);
    $viewer = User::factory()->create();
    $opponent = User::factory()->create();
    UserBlock::factory()->create([
        'blocker_id' => $viewer->id,
        'blocked_id' => $opponent->id,
    ]);
    $duel = Challenge::factory()->duel()->create([
        'opponent_user_id' => $opponent->id,
    ]);

    expect($policy->view($viewer, $duel))->toBeFalse()
        ->and($policy->join($viewer, $duel))->toBeFalse();
});
