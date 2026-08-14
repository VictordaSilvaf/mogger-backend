<?php

declare(strict_types=1);

use App\Domain\Analysis\Actions\ProcessVideoAura;
use App\Domain\Analysis\AuraAi\AuraAiManager;
use App\Domain\Analysis\AuraAi\Drivers\HttpAuraAiDriver;
use App\Domain\Analysis\AuraAi\Drivers\OpenAiAuraAiDriver;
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

it('resolves the openai ai driver when configured', function (): void {
    config()->set('mogger.analysis.ai_driver', 'openai');

    expect(app(AuraAiManager::class)->driver())->toBeInstanceOf(OpenAiAuraAiDriver::class);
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

it('completes analysis through the processor with the openai driver', function (): void {
    config()->set('mogger.analysis.ai_driver', 'openai');
    config()->set('services.openai.api_key', 'sk-test');
    config()->set('mogger.analysis.drivers.openai.base_url', 'https://api.openai.com/v1');

    Http::fake([
        'https://api.openai.com/v1/chat/completions' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => json_encode([
                            'tier' => 'divina',
                            'score' => 880,
                            'metrics' => [
                                'energy' => 0.86,
                                'motionIndex' => 84,
                                'audioPeakDb' => -8.2,
                                'presence' => 0.9,
                                'style' => 'commanding',
                                'rationale' => 'High presence and polish.',
                            ],
                        ], JSON_THROW_ON_ERROR),
                    ],
                ],
            ],
        ], 200),
    ]);

    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $analysis = VideoAnalysis::factory()->for($user)->queued()->create([
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
    ]);

    ProcessAuraAnalysisJob::dispatchSync($analysis);

    $result = VideoAnalysisResult::query()->where('analysis_id', $analysis->id)->firstOrFail();

    expect($analysis->refresh()->status)->toBe(VideoAnalysisStatus::Completed)
        ->and($result->tier_id)->toBe(AuraTier::Divina)
        ->and($result->score)->toBe(880)
        ->and($result->metrics['ai_driver'])->toBe('openai');

    Http::assertSentCount(1);
});
