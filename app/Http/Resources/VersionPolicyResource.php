<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\AppVersionPolicy;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AppVersionPolicy
 */
final class VersionPolicyResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'min_version' => $this->min_version,
            'latest_version' => $this->latest_version,
            'force_update' => $this->force_update,
            'message' => $this->message,
        ];
    }
}
