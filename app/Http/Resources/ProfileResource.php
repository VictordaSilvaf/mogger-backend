<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin Profile
 */
final class ProfileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $disk = config('filesystems.media');
        $disk = is_string($disk) && $disk !== '' ? $disk : 'public';

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'username' => $this->username,
            'display_name' => $this->display_name,
            'bio' => $this->bio,
            'default_visibility' => $this->default_visibility->value,
            'is_public_profile' => $this->is_public_profile,
            'avatar_url' => $this->avatar_path === null ? null : Storage::disk($disk)->url($this->avatar_path),
            'banner_url' => $this->banner_path === null ? null : Storage::disk($disk)->url($this->banner_path),
            'xp' => $this->xp,
            'level' => $this->level,
            'aura_tier' => $this->aura_tier->value,
            'total_aura' => $this->total_aura,
            'measurements' => $this->measurements,
            'best_tier_id' => $this->best_tier_id?->value,
            'streak_days' => $this->streak_days,
            'last_measure_date' => $this->last_measure_date?->toDateString(),
            'subscription_tier' => $this->subscription_tier->value,
            'subscription_expires_at' => $this->subscription_expires_at,
            'revenuecat_app_user_id' => $this->revenuecat_app_user_id,
        ];
    }
}
