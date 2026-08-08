<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\VideoAnalysis;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin VideoAnalysis
 */
final class FeedPostResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $disk = config('filesystems.media');
        $disk = is_string($disk) && $disk !== '' ? $disk : 'public';
        $profile = $this->user->profile;
        $attributes = $this->resource instanceof VideoAnalysis
            ? $this->resource->getAttributes()
            : [];

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'status' => $this->status->value,
            'posted_at' => $this->posted_at,
            'created_at' => $this->created_at,
            'visibility' => $this->visibility->value,
            'title' => $this->title,
            'score' => $this->result?->score,
            'tier_id' => $this->result?->tier_id->value,
            'username' => $profile?->username,
            'display_name' => $profile?->display_name,
            'avatar_url' => $profile?->avatar_path === null
                ? null
                : Storage::disk($disk)->url($profile->avatar_path),
            'level' => $profile?->level,
            'thumbnail_sm_url' => $this->thumbnail_sm_path === null ? null : Storage::disk($disk)->url($this->thumbnail_sm_path),
            'thumbnail_md_url' => $this->thumbnail_md_path === null ? null : Storage::disk($disk)->url($this->thumbnail_md_path),
            'thumbnail_lg_url' => $this->thumbnail_lg_path === null ? null : Storage::disk($disk)->url($this->thumbnail_lg_path),
            'like_count' => $this->like_count,
            'comment_count' => $this->comment_count,
            'liked_by_me' => (bool) ($attributes['liked_by_me'] ?? false),
            'video_url' => isset($attributes['video_url']) && is_string($attributes['video_url'])
                ? $attributes['video_url']
                : null,
        ];
    }
}
