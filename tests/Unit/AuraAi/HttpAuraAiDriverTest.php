<?php

declare(strict_types=1);

use App\Domain\Analysis\AuraAi\Drivers\HttpAuraAiDriver;
use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Enums\AuraTier;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\Http;
use RuntimeException;

it('maps a successful http ai response into aura inference', function (): void {
    config()->set('mogger.analysis.drivers.http.url', 'https://ai.example.test/aura');
    config()->set('mogger.analysis.drivers.http.token', 'secret-token');
    config()->set('mogger.analysis.drivers.http.timeout', 15);

    Http::fake([
        'https://ai.example.test/aura' => Http::response([
            'tier' => 'rara',
            'score' => 220,
            'metrics' => [
                'energy' => 0.42,
                'motionIndex' => 41.5,
            ],
            'provider_detail' => [
                'model' => 'aura-v1',
            ],
        ], 200),
    ]);

    $user = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($user)->create([
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
    ]);

    $media = new PreparedVideoMedia(
        storageKey: 'videos/'.$user->id.'/clip.mp4',
        signedUrl: 'https://cdn.example.test/video.mp4',
        localPath: null,
        framePaths: [],
        features: ['durationMs' => 8_000],
        steps: [],
    );

    $inference = app(HttpAuraAiDriver::class)->analyze($analysis, $media);

    expect($inference->tier)->toBe(AuraTier::Rara)
        ->and($inference->score)->toBe(220)
        ->and($inference->metrics['provider'])->toBe('http')
        ->and($inference->metrics['energy'])->toBe(0.42)
        ->and($inference->providerDetail['driver'])->toBe('http')
        ->and($inference->providerDetail['model'])->toBe('aura-v1');

    Http::assertSent(function ($request): bool {
        return $request->url() === 'https://ai.example.test/aura'
            && $request->hasHeader('Authorization', 'Bearer secret-token')
            && $request['video_url'] === 'https://cdn.example.test/video.mp4';
    });
});

it('fails when the http ai endpoint is not configured', function (): void {
    config()->set('mogger.analysis.drivers.http.url', '');

    $user = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($user)->create([
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
    ]);
    $media = new PreparedVideoMedia(
        storageKey: 'videos/'.$user->id.'/clip.mp4',
        signedUrl: null,
        localPath: null,
        framePaths: [],
        features: [],
        steps: [],
    );

    expect(fn () => app(HttpAuraAiDriver::class)->analyze($analysis, $media))
        ->toThrow(RuntimeException::class, 'HTTP aura AI driver requires');
});

it('fails when the http ai endpoint returns an error status', function (): void {
    config()->set('mogger.analysis.drivers.http.url', 'https://ai.example.test/aura');

    Http::fake([
        'https://ai.example.test/aura' => Http::response(['error' => 'nope'], 503),
    ]);

    $user = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($user)->create([
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
    ]);
    $media = new PreparedVideoMedia(
        storageKey: 'videos/'.$user->id.'/clip.mp4',
        signedUrl: 'https://cdn.example.test/video.mp4',
        localPath: null,
        framePaths: [],
        features: [],
        steps: [],
    );

    expect(fn () => app(HttpAuraAiDriver::class)->analyze($analysis, $media))
        ->toThrow(RuntimeException::class, 'status 503');
});
