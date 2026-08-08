<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\CreateReport;
use App\Http\Requests\StoreReportRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

final class StoreReport
{
    public function __invoke(StoreReportRequest $request, CreateReport $createReport): JsonResponse
    {
        /** @var User $reporter */
        $reporter = $request->user();

        /** @var array{reason: string, reported_user_id?: string|null, analysis_id?: string|null, comment_id?: string|null} $data */
        $data = $request->validated();

        $report = $createReport($reporter, $data);

        return response()->json([
            'data' => [
                'id' => $report->id,
                'reason' => $report->reason,
            ],
        ], 201);
    }
}
