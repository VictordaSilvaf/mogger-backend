<?php

declare(strict_types=1);

use App\Domain\Analysis\AuraAi\Drivers\StubAuraAiDriver;
use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Enums\AuraTier;
use App\Models\User;
use App\Models\VideoAnalysis;
use Random\Randomizer;

it('returns a valid aura inference from prepared media features', function (): void {
    $user = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($user)->create([
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
    ]);

    $media = new PreparedVideoMedia(
        storageKey: $analysis->storage_key ?? 'videos/'.$user->id.'/clip.mp4',
        signedUrl: 'http://localhost/storage/videos/'.$user->id.'/clip.mp4',
        localPath: null,
        framePaths: [],
        features: [
            'durationMs' => 8_000,
            'fileSizeBytes' => 2_048_000,
            'framesSampled' => 8,
        ],
        steps: [],
    );

    $inference = (new StubAuraAiDriver(new Randomizer))->analyze($analysis, $media);

    expect($inference->tier)->toBeInstanceOf(AuraTier::class)
        ->and($inference->score)->toBeGreaterThan(0)
        ->and($inference->score)->toBeLessThanOrEqual(999)
        ->and($inference->metrics)->toHaveKeys(['energy', 'durationMs', 'fileSizeBytes', 'stub'])
        ->and($inference->providerDetail['driver'])->toBe('stub');
});
