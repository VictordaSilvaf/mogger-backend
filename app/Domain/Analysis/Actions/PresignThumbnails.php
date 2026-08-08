<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Actions;

use App\Domain\Analysis\Contracts\SignsObjectStorage;
use App\Models\VideoAnalysis;

final class PresignThumbnails
{
    public function __construct(private SignsObjectStorage $signsObjectStorage) {}

    /**
     * @return array<string, array{upload_url: string, storage_key: string, headers: array{Content-Type: string}}>
     */
    public function __invoke(VideoAnalysis $analysis, string $contentType = 'image/jpeg'): array
    {
        $ttl = config('mogger.presign.put_ttl_seconds');
        $ttl = is_int($ttl) ? $ttl : 900;
        $expiresAt = now()->addSeconds($ttl);
        $sizes = ['sm', 'md', 'lg'];
        $uploads = [];
        $paths = [];

        foreach ($sizes as $size) {
            $storageKey = sprintf('thumbnails/%s/%s/%s.jpg', $analysis->user_id, $analysis->id, $size);
            $signed = $this->signsObjectStorage->temporaryUploadUrl(
                $storageKey,
                $expiresAt,
                ['Content-Type' => $contentType],
            );

            $uploads[$size] = [
                'upload_url' => $signed['url'],
                'storage_key' => $storageKey,
                'headers' => [
                    'Content-Type' => $contentType,
                ],
            ];
            $paths["thumbnail_{$size}_path"] = $storageKey;
        }

        $analysis->update($paths);

        return $uploads;
    }
}
