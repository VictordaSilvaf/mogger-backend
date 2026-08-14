<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Data;

final readonly class PreparedVideoMedia
{
    /**
     * @param  list<string>  $framePaths
     * @param  array<string, mixed>  $features
     * @param  list<array{name: string, detail: array<string, mixed>}>  $steps
     */
    public function __construct(
        public string $storageKey,
        public ?string $signedUrl,
        public ?string $localPath,
        public array $framePaths,
        public array $features,
        public array $steps,
    ) {}
}
