<?php

declare(strict_types=1);

namespace App\Domain\Analysis\AuraAi;

use App\Domain\Analysis\AuraAi\Drivers\HttpAuraAiDriver;
use App\Domain\Analysis\AuraAi\Drivers\OpenAiAuraAiDriver;
use App\Domain\Analysis\AuraAi\Drivers\StubAuraAiDriver;
use App\Domain\Analysis\Contracts\AnalyzesAura;
use Illuminate\Support\Manager;
use InvalidArgumentException;

/**
 * @method AnalyzesAura driver(?string $driver = null)
 */
final class AuraAiManager extends Manager
{
    public function getDefaultDriver(): string
    {
        $driver = config('mogger.analysis.ai_driver', 'stub');

        return is_string($driver) && $driver !== '' ? $driver : 'stub';
    }

    protected function createStubDriver(): AnalyzesAura
    {
        return $this->container->make(StubAuraAiDriver::class);
    }

    protected function createHttpDriver(): AnalyzesAura
    {
        return $this->container->make(HttpAuraAiDriver::class);
    }

    protected function createOpenaiDriver(): AnalyzesAura
    {
        return $this->container->make(OpenAiAuraAiDriver::class);
    }

    protected function createDriver($driver): AnalyzesAura
    {
        try {
            /** @var AnalyzesAura $instance */
            $instance = parent::createDriver($driver);

            return $instance;
        } catch (InvalidArgumentException $exception) {
            throw new InvalidArgumentException(
                "Aura AI driver [{$driver}] is not supported. Supported drivers: stub, http, openai.",
                previous: $exception,
            );
        }
    }
}
