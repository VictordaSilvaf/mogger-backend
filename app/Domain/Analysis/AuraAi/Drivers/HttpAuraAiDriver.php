<?php

declare(strict_types=1);

namespace App\Domain\Analysis\AuraAi\Drivers;

use App\Domain\Analysis\AuraAi\MapAuraInferenceResponse;
use App\Domain\Analysis\Contracts\AnalyzesAura;
use App\Domain\Analysis\Data\AuraInference;
use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Models\VideoAnalysis;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

final class HttpAuraAiDriver implements AnalyzesAura
{
    public function __construct(private MapAuraInferenceResponse $mapAuraInferenceResponse) {}

    public function analyze(VideoAnalysis $analysis, PreparedVideoMedia $media): AuraInference
    {
        $url = config('mogger.analysis.drivers.http.url');
        $url = is_string($url) ? mb_trim($url) : '';

        if ($url === '') {
            throw new RuntimeException('HTTP aura AI driver requires mogger.analysis.drivers.http.url.');
        }

        $timeout = config('mogger.analysis.drivers.http.timeout');
        $timeout = is_numeric($timeout) ? (int) $timeout : 60;

        $token = config('mogger.analysis.drivers.http.token');
        $token = is_string($token) && $token !== '' ? $token : null;

        $payload = [
            'analysis_id' => $analysis->id,
            'user_id' => $analysis->user_id,
            'storage_key' => $media->storageKey,
            'video_url' => $media->signedUrl,
            'content_type' => $analysis->content_type,
            'duration_ms' => $analysis->duration_ms,
            'file_size_bytes' => $analysis->file_size_bytes,
            'source' => $analysis->source->value,
            'features' => $media->features,
            'frame_paths' => $media->framePaths,
        ];

        try {
            $request = Http::acceptJson()
                ->asJson()
                ->timeout($timeout);

            if ($token !== null) {
                $request = $request->withToken($token);
            }

            $response = $request->post($url, $payload);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Aura AI HTTP provider is unreachable.', previous: $exception);
        }

        if (! $response->successful()) {
            Log::warning('Aura AI HTTP provider returned an error response.', [
                'analysis_id' => $analysis->id,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new RuntimeException('Aura AI HTTP provider failed with status '.$response->status().'.');
        }

        /** @var array<string, mixed> $body */
        $body = $response->json() ?? [];

        return ($this->mapAuraInferenceResponse)($body, 'http');
    }
}
