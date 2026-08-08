<?php

declare(strict_types=1);

namespace App\Http\Analysis;

use App\Http\Resources\VideoAnalysisResultResource;
use App\Models\VideoAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ShowResult
{
    public function __invoke(Request $request, VideoAnalysis $analysis): VideoAnalysisResultResource
    {
        Gate::authorize('view', $analysis);

        $result = $analysis->result;

        if ($result === null) {
            throw new NotFoundHttpException;
        }

        return VideoAnalysisResultResource::make($result);
    }
}
