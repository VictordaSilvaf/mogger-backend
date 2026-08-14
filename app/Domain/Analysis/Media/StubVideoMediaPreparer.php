<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Media;

use App\Domain\Analysis\Contracts\PreparesVideoForAnalysis;
use App\Domain\Analysis\Contracts\SignsObjectStorage;
use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

final class StubVideoMediaPreparer implements PreparesVideoForAnalysis
{
    public function __construct(private SignsObjectStorage $objectStorage) {}

    public function __invoke(VideoAnalysis $analysis): PreparedVideoMedia
    {
        $storageKey = $analysis->storage_key;

        if ($storageKey === null || $storageKey === '') {
            throw new RuntimeException('Video analysis is missing a storage key.');
        }

        $ttl = config('mogger.presign.get_ttl_seconds');
        $ttl = is_numeric($ttl) ? (int) $ttl : 900;

        $signedUrl = $this->objectStorage->temporaryUrl(
            $storageKey,
            now()->addSeconds($ttl),
        );

        $disk = config('filesystems.media');
        $disk = is_string($disk) && $disk !== '' ? $disk : 'public';
        $localPath = $this->resolveLocalPath($disk, $storageKey);

        $durationMs = $analysis->duration_ms ?? 0;
        $framesSampled = max(8, (int) round(($durationMs > 0 ? $durationMs : 1000) / 1000));

        $features = [
            'durationMs' => $durationMs,
            'fileSizeBytes' => $analysis->file_size_bytes ?? 0,
            'contentType' => $analysis->content_type,
            'framesSampled' => $framesSampled,
        ];

        return new PreparedVideoMedia(
            storageKey: $storageKey,
            signedUrl: $signedUrl,
            localPath: $localPath,
            framePaths: [],
            features: $features,
            steps: [
                [
                    'name' => 'resolve_media',
                    'detail' => [
                        'storageKey' => $storageKey,
                        'hasSignedUrl' => $signedUrl !== '',
                        'hasLocalPath' => $localPath !== null,
                    ],
                ],
                [
                    'name' => 'extract_frames',
                    'detail' => [
                        'note' => 'stub preparer — swap PreparesVideoForAnalysis for ffmpeg/vision extraction',
                        'framesSampled' => $framesSampled,
                    ],
                ],
                [
                    'name' => 'analyze_audio',
                    'detail' => [
                        'note' => 'stub preparer — plug whisper / audio features here',
                    ],
                ],
                [
                    'name' => 'analyze_motion',
                    'detail' => [
                        'note' => 'stub preparer — plug pose / optical flow here',
                    ],
                ],
            ],
        );
    }

    private function resolveLocalPath(string $disk, string $storageKey): ?string
    {
        try {
            $driver = config('filesystems.disks.'.$disk.'.driver');

            if ($driver !== 'local') {
                return null;
            }

            return Storage::disk($disk)->path($storageKey);
        } catch (Throwable) {
            return null;
        }
    }
}
