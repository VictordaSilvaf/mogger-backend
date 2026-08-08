<?php

declare(strict_types=1);

namespace App\Http\Analysis;

use App\Http\Resources\VideoAnalysisResource;
use App\Models\VideoAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class Show
{
    public function __invoke(Request $request, VideoAnalysis $analysis): VideoAnalysisResource
    {
        Gate::authorize('view', $analysis);

        return VideoAnalysisResource::make($analysis->load('result'));
    }
}
