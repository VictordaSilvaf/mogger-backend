<?php

declare(strict_types=1);

namespace App\Http\Analysis;

use App\Domain\Analysis\Actions\CreateAnalysis;
use App\Http\Requests\StoreAnalysisRequest;
use App\Http\Resources\VideoAnalysisResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

final class Store
{
    public function __invoke(StoreAnalysisRequest $request, CreateAnalysis $createAnalysis): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        /** @var array{source: string, duration_ms: int, file_size_bytes: int, content_type: string, file_name: string, visibility?: string, challenge_id?: string|null, title?: string|null} $data */
        $data = $request->validated();

        $created = $createAnalysis($user, $data);

        return response()->json([
            'data' => [
                'analysis' => VideoAnalysisResource::make($created['analysis'])->resolve(),
                'upload_url' => $created['upload_url'],
                'storage_key' => $created['storage_key'],
                'headers' => $created['headers'],
            ],
        ], 201);
    }
}
