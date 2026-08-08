<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\VideoAnalysis;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin VideoAnalysis
 */
final class VideoAnalysisResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'status' => $this->status->value,
            'source' => $this->source->value,
            'storage_key' => $this->storage_key,
            'content_type' => $this->content_type,
            'duration_ms' => $this->duration_ms,
            'file_size_bytes' => $this->file_size_bytes,
            'error_message' => $this->error_message,
            'visibility' => $this->visibility->value,
            'posted_at' => $this->posted_at,
            'challenge_id' => $this->challenge_id,
            'priority' => $this->priority,
            'title' => $this->title,
            'thumbnail_sm_path' => $this->thumbnail_sm_path,
            'thumbnail_md_path' => $this->thumbnail_md_path,
            'thumbnail_lg_path' => $this->thumbnail_lg_path,
            'completed_at' => $this->completed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'result' => $this->whenLoaded('result', fn (): ?VideoAnalysisResultResource => $this->result === null
                ? null
                : VideoAnalysisResultResource::make($this->result)),
        ];
    }
}
