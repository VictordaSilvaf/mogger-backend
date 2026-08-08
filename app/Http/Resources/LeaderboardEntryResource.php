<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\ChallengeEntry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin ChallengeEntry
 */
final class LeaderboardEntryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $disk = config('filesystems.media');
        $disk = is_string($disk) && $disk !== '' ? $disk : 'public';
        $user = $this->user;
        $profile = $user === null ? null : $user->profile;
        $analysis = $this->analysis;
        $attributes = $this->resource instanceof ChallengeEntry
            ? $this->resource->getAttributes()
            : [];

        return [
            'rank' => $attributes['rank'] ?? null,
            'id' => $this->id,
            'user_id' => $this->user_id,
            'analysis_id' => $this->analysis_id,
            'score' => $this->score,
            'tier_id' => $this->tier_id?->value,
            'created_at' => $this->created_at,
            'username' => $profile?->username,
            'display_name' => $profile?->display_name,
            'avatar_url' => $profile?->avatar_path === null
                ? null
                : Storage::disk($disk)->url($profile->avatar_path),
            'level' => $profile?->level,
            'thumbnail_sm_url' => $analysis?->thumbnail_sm_path === null
                ? null
                : Storage::disk($disk)->url($analysis->thumbnail_sm_path),
            'thumbnail_md_url' => $analysis?->thumbnail_md_path === null
                ? null
                : Storage::disk($disk)->url($analysis->thumbnail_md_path),
            'thumbnail_lg_url' => $analysis?->thumbnail_lg_path === null
                ? null
                : Storage::disk($disk)->url($analysis->thumbnail_lg_path),
        ];
    }
}
