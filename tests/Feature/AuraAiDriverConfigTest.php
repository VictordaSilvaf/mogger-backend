<?php

declare(strict_types=1);

use App\Domain\Analysis\Actions\ProcessVideoAura;
use App\Domain\Analysis\AuraAi\AuraAiManager;
use App\Domain\Analysis\AuraAi\Drivers\HttpAuraAiDriver;
use App\Domain\Analysis\AuraAi\Drivers\StubAuraAiDriver;
use App\Domain\Analysis\Contracts\AnalyzesAura;
use App\Domain\Analysis\Contracts\ComputesAura;
use App\Domain\Analysis\Contracts\PreparesVideoForAnalysis;
use App\Domain\Analysis\Media\StubVideoMediaPreparer;
use App\Enums\AuraTier;
use App\Enums\VideoAnalysisStatus;
use App\Jobs\ProcessAuraAnalysisJob;
use App\Models\Profile;
use App\Models\User;
use App\Models\VideoAnalysis;
use App\Models\VideoAnalysisResult;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;

it('binds the video processor and stub ai driver by default', function (): void {
    expect(app(ComputesAura::class))->toBeInstanceOf(ProcessVideoAura::class)
        ->and(app(PreparesVideoForAnalysis::class))->toBeInstanceOf(StubVideoMediaPreparer::class)
        ->and(app(AnalyzesAura::class))->toBeInstanceOf(StubAuraAiDriver::class)
        ->and(app(AuraAiManager::class)->getDefaultDriver())->toBe('stub');
});

it('resolves the http ai driver when configured', function (): void {
    config()->set('mogger.analysis.ai_driver', 'http');

    expect(app(AuraAiManager::class)->driver())->toBeInstanceOf(HttpAuraAiDriver::class);
});

it('rejects unknown ai drivers', function (): void {
    expect(fn () => app(AuraAiManager::class)->driver('nope'))
        ->toThrow(InvalidArgumentException::class, 'Aura AI driver [nope] is not supported');
});

it('completes analysis through the processor with the http ai driver', function (): void {
    config()->set('mogger.analysis.ai_driver', 'http');
    config()->set('mogger.analysis.drivers.http.url', 'https://ai.example.test/aura');

    Http::fake([
        'https://ai.example.test/aura' => Http::response([
            'tier' => 'lendaria',
            'score' => 700,
            'metrics' => [
                'energy' => 0.71,
                'model' => 'external-v1',
            ],
        ], 200),
    ]);

    $user = User::factory()->create();
    Profile::factory()->for($user)->create([
        'xp' => 0,
        'total_aura' => 0,
        'measurements' => 0,
    ]);
    $analysis = VideoAnalysis::factory()->for($user)->queued()->create([
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
    ]);

    ProcessAuraAnalysisJob::dispatchSync($analysis);

    $analysis->refresh();
    $result = VideoAnalysisResult::query()->where('analysis_id', $analysis->id)->firstOrFail();

    expect($analysis->status)->toBe(VideoAnalysisStatus::Completed)
        ->and($result->tier_id)->toBe(AuraTier::Lendaria)
        ->and($result->score)->toBe(700)
        ->and($result->metrics['ai_driver'])->toBe('http')
        ->and($analysis->events()->where('step', 'ai_inference')->exists())->toBeTrue()
        ->and($analysis->events()->where('step', 'compute_metrics')->exists())->toBeTrue();

    Http::assertSentCount(1);
});
