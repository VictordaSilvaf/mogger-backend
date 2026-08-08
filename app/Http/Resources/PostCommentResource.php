<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\PostComment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin PostComment
 */
final class PostCommentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $disk = config('filesystems.media');
        $disk = is_string($disk) && $disk !== '' ? $disk : 'public';
        $profile = $this->user->profile;
        $attributes = $this->resource instanceof PostComment
            ? $this->resource->getAttributes()
            : [];

        return [
            'id' => $this->id,
            'analysis_id' => $this->analysis_id,
            'user_id' => $this->user_id,
            'body' => $this->body,
            'parent_id' => $this->parent_id,
            'like_count' => $this->like_count,
            'created_at' => $this->created_at,
            'username' => $profile?->username,
            'display_name' => $profile?->display_name,
            'avatar_url' => $profile?->avatar_path === null
                ? null
                : Storage::disk($disk)->url($profile->avatar_path),
            'liked_by_me' => (bool) ($attributes['liked_by_me'] ?? false),
        ];
    }
}
