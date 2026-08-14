<?php

declare(strict_types=1);

namespace App\Domain\Analysis\AuraAi;

use App\Domain\Analysis\Data\AuraInference;
use App\Enums\AuraTier;
use InvalidArgumentException;
use Throwable;

final class MapAuraInferenceResponse
{
    /**
     * @param  array<string, mixed>  $body
     * @param  array<string, mixed>  $providerDetail
     */
    public function __invoke(array $body, string $provider, array $providerDetail = []): AuraInference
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
        $metrics['provider'] = $provider;

        $detail = $body['provider_detail'] ?? $providerDetail;

        if (! is_array($detail)) {
            $detail = $providerDetail;
        }

        /** @var array<string, mixed> $detail */
        $detail = [...$providerDetail, ...$detail];
        $detail['driver'] = $provider;

        return new AuraInference(
            tier: $tier,
            score: $score,
            metrics: $metrics,
            providerDetail: $detail,
        );
    }
}
