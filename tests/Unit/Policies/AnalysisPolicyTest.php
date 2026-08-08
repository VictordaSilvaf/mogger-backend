<?php

declare(strict_types=1);

use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Models\User;
use App\Models\VideoAnalysis;
use App\Policies\AnalysisPolicy;

it('allows the owner to view any status', function (): void {
    $policy = new AnalysisPolicy;
    $owner = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($owner)->create([
        'status' => VideoAnalysisStatus::PendingUpload,
        'visibility' => ProfileVisibility::Private,
    ]);

    expect($policy->view($owner, $analysis))->toBeTrue()
        ->and($policy->update($owner, $analysis))->toBeTrue();
});

it('allows others to view only public completed analyses', function (): void {
    $policy = new AnalysisPolicy;
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    $publicCompleted = VideoAnalysis::factory()->for($owner)->public()->completed()->create();
    $publicQueued = VideoAnalysis::factory()->for($owner)->public()->queued()->create();
    $privateCompleted = VideoAnalysis::factory()->for($owner)->completed()->create();

    expect($policy->view($viewer, $publicCompleted))->toBeTrue()
        ->and($policy->view($viewer, $publicQueued))->toBeFalse()
        ->and($policy->view($viewer, $privateCompleted))->toBeFalse()
        ->and($policy->update($viewer, $publicCompleted))->toBeFalse();
});
