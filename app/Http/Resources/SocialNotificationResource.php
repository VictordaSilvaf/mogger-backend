<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\SocialNotification;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin SocialNotification
 */
final class SocialNotificationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $disk = config('filesystems.media');
        $disk = is_string($disk) && $disk !== '' ? $disk : 'public';
        $profile = $this->actor->profile;

        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'analysis_id' => $this->analysis_id,
            'comment_id' => $this->comment_id,
            'read_at' => $this->read_at,
            'created_at' => $this->created_at,
            'actor' => [
                'user_id' => $this->actor_id,
                'username' => $profile?->username,
                'display_name' => $profile?->display_name,
                'avatar_url' => $profile?->avatar_path === null
                    ? null
                    : Storage::disk($disk)->url($profile->avatar_path),
            ],
        ];
    }
}
