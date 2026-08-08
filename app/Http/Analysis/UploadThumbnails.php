<?php

declare(strict_types=1);

namespace App\Http\Analysis;

use App\Domain\Analysis\Actions\PresignThumbnails;
use App\Http\Requests\UploadThumbnailsRequest;
use App\Models\VideoAnalysis;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

final class UploadThumbnails
{
    public function __invoke(UploadThumbnailsRequest $request, VideoAnalysis $analysis, PresignThumbnails $presignThumbnails): JsonResponse
    {
        Gate::authorize('update', $analysis);

        $contentType = $request->validated('content_type') ?? 'image/jpeg';
        $contentType = is_string($contentType) ? $contentType : 'image/jpeg';

        return response()->json([
            'data' => $presignThumbnails($analysis, $contentType),
        ]);
    }
}
