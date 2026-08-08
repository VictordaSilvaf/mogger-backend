<?php

declare(strict_types=1);

use App\Models\PostComment;
use App\Models\User;
use App\Models\VideoAnalysis;
use App\Policies\PostCommentPolicy;

it('allows viewing a comment when the analysis is viewable', function (): void {
    $policy = new PostCommentPolicy;
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($owner)->public()->completed()->create();
    $comment = PostComment::factory()->for($analysis, 'analysis')->for($owner)->create();

    expect($policy->view($viewer, $comment))->toBeTrue()
        ->and($policy->delete($owner, $comment))->toBeTrue()
        ->and($policy->delete($viewer, $comment))->toBeFalse();
});

it('denies viewing a comment on a private third-party post', function (): void {
    $policy = new PostCommentPolicy;
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($owner)->completed()->create();
    $comment = PostComment::factory()->for($analysis, 'analysis')->for($owner)->create();

    expect($policy->view($viewer, $comment))->toBeFalse();
});
