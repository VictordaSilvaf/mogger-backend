<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Contracts;

use DateTimeInterface;

interface SignsObjectStorage
{
    /**
     * @param  array<string, string>  $headers
     * @return array{url: string, headers: array<string, string>}
     */
    public function temporaryUploadUrl(string $path, DateTimeInterface $expiresAt, array $headers = []): array;

    public function temporaryUrl(string $path, DateTimeInterface $expiresAt): string;
}
