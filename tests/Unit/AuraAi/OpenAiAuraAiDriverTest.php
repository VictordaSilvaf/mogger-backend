<?php

declare(strict_types=1);

use App\Domain\Analysis\AuraAi\Drivers\OpenAiAuraAiDriver;
use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Enums\AuraTier;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

it('maps an openai chat completion into aura inference', function (): void {
    config()->set('services.openai.api_key', 'sk-test');
    config()->set('mogger.analysis.drivers.openai.model', 'gpt-4o');
    config()->set('mogger.analysis.drivers.openai.base_url', 'https://api.openai.com/v1');

    Http::fake([
        'https://api.openai.com/v1/chat/completions' => Http::response([
            'id' => 'chatcmpl_test',
            'choices' => [
                [
                    'message' => [
                        'role' => 'assistant',
                        'content' => json_encode([
                            'tier' => 'epica',
                            'score' => 455,
                            'metrics' => [
                                'energy' => 0.61,
                                'motionIndex' => 58.2,
                                'audioPeakDb' => -11.4,
                                'presence' => 0.7,
                                'style' => 'confident',
                                'rationale' => 'Strong posture and motion energy.',
                            ],
                        ], JSON_THROW_ON_ERROR),
                    ],
                ],
            ],
            'usage' => [
                'prompt_tokens' => 120,
                'completion_tokens' => 40,
                'total_tokens' => 160,
            ],
        ], 200),
    ]);

    $user = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($user)->create([
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
        'duration_ms' => 8_000,
        'file_size_bytes' => 2_048_000,
        'title' => 'Morning aura',
    ]);

    $media = new PreparedVideoMedia(
        storageKey: 'videos/'.$user->id.'/clip.mp4',
        signedUrl: 'https://cdn.example.test/video.mp4',
        localPath: null,
        framePaths: [],
        features: ['durationMs' => 8_000, 'framesSampled' => 8],
        steps: [],
    );

    $inference = app(OpenAiAuraAiDriver::class)->analyze($analysis, $media);

    expect($inference->tier)->toBe(AuraTier::Epica)
        ->and($inference->score)->toBe(455)
        ->and($inference->metrics['provider'])->toBe('openai')
        ->and($inference->metrics['energy'])->toBe(0.61)
        ->and($inference->providerDetail['driver'])->toBe('openai')
        ->and($inference->providerDetail['model'])->toBe('gpt-4o')
        ->and($inference->providerDetail['images_sent'])->toBe(0);

    Http::assertSent(function ($request): bool {
        $data = $request->data();

        return $request->url() === 'https://api.openai.com/v1/chat/completions'
            && $request->hasHeader('Authorization', 'Bearer sk-test')
            && ($data['model'] ?? null) === 'gpt-4o'
            && ($data['response_format']['type'] ?? null) === 'json_schema';
    });
});

it('attaches thumbnail images as vision inputs when available', function (): void {
    config()->set('services.openai.api_key', 'sk-test');
    config()->set('mogger.analysis.drivers.openai.base_url', 'https://api.openai.com/v1');
    config()->set('filesystems.media', 'public');

    Storage::fake('public');
    Storage::disk('public')->put('thumbs/sm.jpg', 'fake-image-bytes');

    Http::fake([
        'https://api.openai.com/v1/chat/completions' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => json_encode([
                            'tier' => 'rara',
                            'score' => 180,
                            'metrics' => [
                                'energy' => 0.33,
                                'motionIndex' => 30,
                                'audioPeakDb' => -16,
                                'presence' => 0.4,
                                'style' => 'calm',
                                'rationale' => 'Soft presence from thumbnail.',
                            ],
                        ], JSON_THROW_ON_ERROR),
                    ],
                ],
            ],
        ], 200),
    ]);

    $user = User::factory()->create();
    $analysis = VideoAnalysis::factory()->for($user)->create([
        'storage_key' => 'videos/'.$user->id.'/clip.mp4',
        'thumbnail_sm_path' => 'thumbs/sm.jpg',
    ]);

    $media = new PreparedVideoMedia(
        storageKey: 'videos/'.$user->id.'/clip.mp4',
        signedUrl: null,
        localPath: null,
        framePaths: [],
        features: [],
        steps: [],
    );

    $inference = app(OpenAiAuraAiDriver::class)->analyze($analysis, $media);

    expect($inference->providerDetail['images_sent'])->toBe(1);

    Http::assertSent(function ($request): bool {
        $content = $request->data()['messages'][1]['content'] ?? [];

        return is_array($content)
            && count($content) === 2
            && ($content[1]['type'] ?? null) === 'image_url'
            && str_starts_with((string) ($content[1]['image_url']['url'] ?? ''), 'data:image/');
    });
});

it('fails when the openai api key is missing', function (): void {
    config()->set('services.openai.api_key', '');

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

    expect(fn () => app(OpenAiAuraAiDriver::class)->analyze($analysis, $media))
        ->toThrow(RuntimeException::class, 'OPENAI_API_KEY');
});
