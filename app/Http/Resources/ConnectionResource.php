<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin User
 */
final class ConnectionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $disk = config('filesystems.media');
        $disk = is_string($disk) && $disk !== '' ? $disk : 'public';
        $profile = $this->profile;

        return [
            'user_id' => $this->id,
            'username' => $profile?->username,
            'display_name' => $profile?->display_name,
            'avatar_url' => $profile?->avatar_path === null
                ? null
                : Storage::disk($disk)->url($profile->avatar_path),
            'level' => $profile?->level,
        ];
    }
}
