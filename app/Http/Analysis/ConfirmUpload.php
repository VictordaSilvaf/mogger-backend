<?php

declare(strict_types=1);

namespace App\Http\Analysis;

use App\Domain\Analysis\Actions\ConfirmUpload as ConfirmUploadAction;
use App\Http\Resources\VideoAnalysisResource;
use App\Models\VideoAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class ConfirmUpload
{
    public function __invoke(Request $request, VideoAnalysis $analysis, ConfirmUploadAction $confirmUpload): VideoAnalysisResource
    {
        Gate::authorize('update', $analysis);

        return VideoAnalysisResource::make($confirmUpload($analysis));
    }
}
