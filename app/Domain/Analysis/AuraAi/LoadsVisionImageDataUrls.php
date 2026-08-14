<?php

declare(strict_types=1);

namespace App\Domain\Analysis\AuraAi;

use Illuminate\Support\Facades\Storage;
use Throwable;

final class LoadsVisionImageDataUrls
{
    /**
     * @param  list<string>  $paths
     * @return list<string>
     */
    public function __invoke(array $paths, int $maxImages = 8): array
    {
        $disk = config('filesystems.media');
        $disk = is_string($disk) && $disk !== '' ? $disk : 'public';
        $dataUrls = [];

        foreach ($paths as $path) {
            if (count($dataUrls) >= $maxImages) {
                break;
            }

            if ($path === '') {
                continue;
            }

            $dataUrl = $this->toDataUrl($disk, $path);

            if ($dataUrl !== null) {
                $dataUrls[] = $dataUrl;
            }
        }

        return $dataUrls;
    }

    private function toDataUrl(string $disk, string $path): ?string
    {
        try {
            if (is_file($path) && is_readable($path)) {
                $binary = file_get_contents($path);
                $detectedMime = mime_content_type($path);
                $mime = $this->normalizeImageMime(is_string($detectedMime) ? $detectedMime : null);
            } else {
                $filesystem = Storage::disk($disk);

                if (! $filesystem->exists($path)) {
                    return null;
                }

                $binary = $filesystem->get($path);
                $detectedMime = $filesystem->mimeType($path);
                $mime = $this->normalizeImageMime(is_string($detectedMime) ? $detectedMime : null);
            }
        } catch (Throwable) {
            return null;
        }

        if (! is_string($binary) || $binary === '' || $mime === null) {
            return null;
        }

        return 'data:'.$mime.';base64,'.base64_encode($binary);
    }

    private function normalizeImageMime(?string $mime): ?string
    {
        $mime ??= 'image/jpeg';

        if (! str_starts_with($mime, 'image/')) {
            return null;
        }

        return $mime;
    }
}
