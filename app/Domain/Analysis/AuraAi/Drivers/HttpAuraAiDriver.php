<?php

declare(strict_types=1);

namespace App\Domain\Analysis\AuraAi\Drivers;

use App\Domain\Analysis\Contracts\AnalyzesAura;
use App\Domain\Analysis\Data\AuraInference;
use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Enums\AuraTier;
use App\Models\VideoAnalysis;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

final class HttpAuraAiDriver implements AnalyzesAura
{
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

        return $this->mapResponse($body);
    }

    /**
     * @param  array<string, mixed>  $body
     */
    private function mapResponse(array $body): AuraInference
    {
        $tierValue = $body['tier'] ?? null;

        if (! is_string($tierValue)) {
            throw new InvalidArgumentException('Aura AI response is missing a string tier.');
        }

        try {
            $tier = AuraTier::from($tierValue);
        } catch (Throwable $exception) {
            throw new InvalidArgumentException('Aura AI response has an unknown tier: '.$tierValue, previous: $exception);
        }

        $score = $body['score'] ?? null;

        if (! is_int($score) && ! (is_string($score) && ctype_digit($score))) {
            throw new InvalidArgumentException('Aura AI response is missing an integer score.');
        }

        $score = (int) $score;

        if ($score < 0 || $score > 999) {
            throw new InvalidArgumentException('Aura AI score must be between 0 and 999.');
        }

        $metrics = $body['metrics'] ?? [];

        if (! is_array($metrics)) {
            throw new InvalidArgumentException('Aura AI metrics must be an object.');
        }

        /** @var array<string, mixed> $metrics */
        $metrics['provider'] = 'http';

        $detail = $body['provider_detail'] ?? [];

        if (! is_array($detail)) {
            $detail = [];
        }

        /** @var array<string, mixed> $detail */
        $detail['driver'] = 'http';

        return new AuraInference(
            tier: $tier,
            score: $score,
            metrics: $metrics,
            providerDetail: $detail,
        );
    }
}
