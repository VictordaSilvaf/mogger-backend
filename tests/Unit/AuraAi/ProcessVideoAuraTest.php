<?php

declare(strict_types=1);

use App\Domain\Analysis\Actions\ProcessVideoAura;
use App\Domain\Analysis\Contracts\AnalyzesAura;
use App\Domain\Analysis\Contracts\PreparesVideoForAnalysis;
use App\Domain\Analysis\Data\AuraInference;
use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Enums\AuraTier;
use App\Models\User;
use App\Models\VideoAnalysis;
use Mockery;
use Mockery\MockInterface;

it('orchestrates media preparation and the configured ai driver', function (): void {
    $user = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($user)->create([
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
    ]);

    $prepared = new PreparedVideoMedia(
        storageKey: $analysis->storage_key,
        signedUrl: 'http://localhost/storage/'.$analysis->storage_key,
        localPath: null,
        framePaths: [],
        features: ['durationMs' => 8_000, 'framesSampled' => 8],
        steps: [
            ['name' => 'resolve_media', 'detail' => ['storageKey' => $analysis->storage_key]],
        ],
    );

    $this->mock(PreparesVideoForAnalysis::class, function (MockInterface $mock) use ($analysis, $prepared): void {
        $mock->shouldReceive('__invoke')
            ->once()
            ->with(Mockery::on(fn (VideoAnalysis $value): bool => $value->is($analysis)))
            ->andReturn($prepared);
    });

    $this->mock(AnalyzesAura::class, function (MockInterface $mock): void {
        $mock->shouldReceive('analyze')
            ->once()
            ->andReturn(new AuraInference(
                tier: AuraTier::Epica,
                score: 410,
                metrics: ['energy' => 0.55],
                providerDetail: ['driver' => 'fake'],
            ));
    });

    config()->set('mogger.analysis.ai_driver', 'fake');

    $result = $this->app->make(ProcessVideoAura::class)($analysis);

    expect($result['tier'])->toBe(AuraTier::Epica)
        ->and($result['score'])->toBe(410)
        ->and($result['metrics']['ai_driver'])->toBe('fake')
        ->and($result['metrics']['energy'])->toBe(0.55)
        ->and(collect($result['steps'])->pluck('name')->all())
        ->toBe(['resolve_media', 'ai_inference', 'compute_metrics']);
});
