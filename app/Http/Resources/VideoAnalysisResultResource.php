<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\VideoAnalysisResult;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin VideoAnalysisResult
 */
final class VideoAnalysisResultResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'analysis_id' => $this->analysis_id,
            'tier_id' => $this->tier_id->value,
            'score' => $this->score,
            'metrics' => $this->metrics,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
