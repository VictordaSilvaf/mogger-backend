<?php

declare(strict_types=1);

namespace App\Domain\Analysis\AuraAi\Drivers;

use App\Domain\Analysis\AuraAi\LoadsVisionImageDataUrls;
use App\Domain\Analysis\AuraAi\MapAuraInferenceResponse;
use App\Domain\Analysis\Contracts\AnalyzesAura;
use App\Domain\Analysis\Data\AuraInference;
use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Enums\AuraTier;
use App\Models\VideoAnalysis;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

final class OpenAiAuraAiDriver implements AnalyzesAura
{
    public function __construct(
        private MapAuraInferenceResponse $mapAuraInferenceResponse,
        private LoadsVisionImageDataUrls $loadsVisionImageDataUrls,
    ) {}

    public function analyze(VideoAnalysis $analysis, PreparedVideoMedia $media): AuraInference
    {
        $apiKey = config('services.openai.api_key');
        $apiKey = is_string($apiKey) ? mb_trim($apiKey) : '';

        if ($apiKey === '') {
            throw new RuntimeException('OpenAI aura AI driver requires services.openai.api_key (OPENAI_API_KEY).');
        }

        $baseUrl = config('mogger.analysis.drivers.openai.base_url');
        $baseUrl = is_string($baseUrl) && $baseUrl !== ''
            ? mb_rtrim($baseUrl, '/')
            : 'https://api.openai.com/v1';

        $model = config('mogger.analysis.drivers.openai.model');
        $model = is_string($model) && $model !== '' ? $model : 'gpt-4o';

        $timeout = config('mogger.analysis.drivers.openai.timeout');
        $timeout = is_numeric($timeout) ? (int) $timeout : 90;

        $maxImages = config('mogger.analysis.drivers.openai.max_images');
        $maxImages = is_numeric($maxImages) ? max(0, (int) $maxImages) : 8;

        $organization = config('services.openai.organization');
        $organization = is_string($organization) && $organization !== '' ? $organization : null;

        $imagePaths = [
            ...$media->framePaths,
            ...array_values(array_filter([
                $analysis->thumbnail_sm_path,
                $analysis->thumbnail_md_path,
                $analysis->thumbnail_lg_path,
            ], fn (mixed $path): bool => is_string($path) && $path !== '')),
        ];

        /** @var list<string> $imagePaths */
        $dataUrls = ($this->loadsVisionImageDataUrls)($imagePaths, $maxImages);

        $payload = [
            'model' => $model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $this->systemPrompt(),
                ],
                [
                    'role' => 'user',
                    'content' => $this->userContent($analysis, $media, $dataUrls),
                ],
            ],
            'response_format' => [
                'type' => 'json_schema',
                'json_schema' => [
                    'name' => 'mogger_aura_inference',
                    'strict' => true,
                    'schema' => $this->responseSchema(),
                ],
            ],
            'temperature' => 0.2,
        ];

        try {
            $request = Http::baseUrl($baseUrl)
                ->acceptJson()
                ->asJson()
                ->withToken($apiKey)
                ->timeout($timeout);

            if ($organization !== null) {
                $request = $request->withHeader('OpenAI-Organization', $organization);
            }

            $response = $request->post('/chat/completions', $payload);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('OpenAI aura AI provider is unreachable.', previous: $exception);
        }

        if (! $response->successful()) {
            Log::warning('OpenAI aura AI provider returned an error response.', [
                'analysis_id' => $analysis->id,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new RuntimeException('OpenAI aura AI provider failed with status '.$response->status().'.');
        }

        /** @var array<string, mixed> $body */
        $body = $response->json() ?? [];
        $content = data_get($body, 'choices.0.message.content');

        if (! is_string($content) || $content === '') {
            throw new RuntimeException('OpenAI aura AI provider returned an empty completion.');
        }

        $decoded = json_decode($content, true);

        if (! is_array($decoded)) {
            throw new RuntimeException('OpenAI aura AI provider returned invalid JSON content.');
        }

        /** @var array<string, mixed> $decoded */
        return ($this->mapAuraInferenceResponse)($decoded, 'openai', [
            'model' => $model,
            'images_sent' => count($dataUrls),
            'usage' => data_get($body, 'usage'),
        ]);
    }

    private function systemPrompt(): string
    {
        $tiers = implode(', ', array_map(
            static fn (AuraTier $tier): string => $tier->value,
            AuraTier::rankOrder(),
        ));

        return <<<PROMPT
You are the aura scoring engine for Mogger (Medidor de Aura).
Score short social videos for presence, motion energy, style, and impact.
Return only structured JSON matching the schema.
tier must be one of: {$tiers}.
score must be an integer from 0 to 999 and should align with the tier ranges:
comum 12-120, rara 130-320, epica 340-580, lendaria 600-820, divina 840-970, cosmica 999.
If images are provided, prioritize visual evidence. If only metadata is available, estimate conservatively and keep metrics coherent.
PROMPT;
    }

    /**
     * @param  list<string>  $dataUrls
     * @return list<array<string, mixed>>
     */
    private function userContent(VideoAnalysis $analysis, PreparedVideoMedia $media, array $dataUrls): array
    {
        $text = json_encode([
            'analysis_id' => $analysis->id,
            'storage_key' => $media->storageKey,
            'video_url' => $media->signedUrl,
            'content_type' => $analysis->content_type,
            'duration_ms' => $analysis->duration_ms,
            'file_size_bytes' => $analysis->file_size_bytes,
            'source' => $analysis->source->value,
            'title' => $analysis->title,
            'features' => $media->features,
            'images_attached' => count($dataUrls),
            'instruction' => 'Score this Mogger video clip and explain key signals in metrics.rationale.',
        ], JSON_THROW_ON_ERROR);

        $content = [
            [
                'type' => 'text',
                'text' => $text,
            ],
        ];

        foreach ($dataUrls as $dataUrl) {
            $content[] = [
                'type' => 'image_url',
                'image_url' => [
                    'url' => $dataUrl,
                ],
            ];
        }

        return $content;
    }

    /**
     * @return array<string, mixed>
     */
    private function responseSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'tier' => [
                    'type' => 'string',
                    'enum' => array_map(
                        static fn (AuraTier $tier): string => $tier->value,
                        AuraTier::rankOrder(),
                    ),
                ],
                'score' => [
                    'type' => 'integer',
                    'minimum' => 0,
                    'maximum' => 999,
                ],
                'metrics' => [
                    'type' => 'object',
                    'properties' => [
                        'energy' => ['type' => 'number'],
                        'motionIndex' => ['type' => 'number'],
                        'audioPeakDb' => ['type' => 'number'],
                        'presence' => ['type' => 'number'],
                        'style' => ['type' => 'string'],
                        'rationale' => ['type' => 'string'],
                    ],
                    'required' => ['energy', 'motionIndex', 'audioPeakDb', 'presence', 'style', 'rationale'],
                    'additionalProperties' => false,
                ],
            ],
            'required' => ['tier', 'score', 'metrics'],
            'additionalProperties' => false,
        ];
    }
}
