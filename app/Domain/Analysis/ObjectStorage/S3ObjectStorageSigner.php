<?php

declare(strict_types=1);

namespace App\Domain\Analysis\ObjectStorage;

use App\Domain\Analysis\Contracts\SignsObjectStorage;
use DateTimeInterface;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

final class S3ObjectStorageSigner implements SignsObjectStorage
{
    public function __construct(private string $disk) {}

    /**
     * @param  array<string, string>  $headers
     * @return array{url: string, headers: array<string, string>}
     */
    public function temporaryUploadUrl(string $path, DateTimeInterface $expiresAt, array $headers = []): array
    {
        $contentType = $headers['Content-Type'] ?? 'application/octet-stream';

        $signed = Storage::disk($this->disk)->temporaryUploadUrl($path, $expiresAt, [
            'ContentType' => $contentType,
        ]);

        $url = $signed['url'] ?? null;

        if (! is_string($url)) {
            throw new RuntimeException('Unable to generate a temporary upload URL.');
        }

        return [
            'url' => $url,
            'headers' => [
                'Content-Type' => $contentType,
            ],
        ];
    }

    public function temporaryUrl(string $path, DateTimeInterface $expiresAt): string
    {
        return Storage::disk($this->disk)->temporaryUrl($path, $expiresAt);
    }
}
