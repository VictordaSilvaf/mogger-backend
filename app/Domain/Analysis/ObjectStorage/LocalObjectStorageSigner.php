<?php

declare(strict_types=1);

namespace App\Domain\Analysis\ObjectStorage;

use App\Domain\Analysis\Contracts\SignsObjectStorage;
use DateTimeInterface;

final class LocalObjectStorageSigner implements SignsObjectStorage
{
    /**
     * @param  array<string, string>  $headers
     * @return array{url: string, headers: array<string, string>}
     */
    public function temporaryUploadUrl(string $path, DateTimeInterface $expiresAt, array $headers = []): array
    {
        return [
            'url' => $this->temporaryUrl($path, $expiresAt),
            'headers' => [
                'Content-Type' => $headers['Content-Type'] ?? 'application/octet-stream',
            ],
        ];
    }

    public function temporaryUrl(string $path, DateTimeInterface $expiresAt): string
    {
        $appUrl = config('app.url');
        $appUrl = is_string($appUrl) ? mb_rtrim($appUrl, '/') : 'http://localhost';

        return $appUrl.'/storage/'.$path.'?expires='.$expiresAt->getTimestamp();
    }
}
