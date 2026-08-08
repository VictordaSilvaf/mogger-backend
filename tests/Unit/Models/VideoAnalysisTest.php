<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\VideoAnalysis;
use App\Models\VideoAnalysisResult;

test('to array', function (): void {
    $analysis = VideoAnalysis::factory()->create()->refresh();

    expect(array_keys($analysis->toArray()))
        ->toBe([
            'id',
            'user_id',
            'status',
            'source',
            'storage_key',
            'content_type',
            'duration_ms',
            'file_size_bytes',
            'error_message',
            'visibility',
            'posted_at',
            'challenge_id',
            'priority',
            'title',
            'thumbnail_sm_path',
            'thumbnail_md_path',
            'thumbnail_lg_path',
            'completed_at',
            'created_at',
            'updated_at',
            'like_count',
            'comment_count',
        ]);
});

it('belongs to a user and may have a result', function (): void {
    $user = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($user)->completed()->create();
    $result = VideoAnalysisResult::factory()->for($analysis, 'analysis')->create();

    expect($analysis->user->is($user))->toBeTrue()
        ->and($user->analyses->contains($analysis))->toBeTrue()
        ->and($analysis->result?->is($result))->toBeTrue();
});
