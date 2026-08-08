<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Challenge;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Challenge
 */
final class ChallengeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'status' => $this->status->value,
            'title' => $this->title,
            'description' => $this->description,
            'rules' => $this->rules,
            'reward_xp' => $this->reward_xp,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'created_by' => $this->created_by,
            'opponent_analysis_id' => $this->opponent_analysis_id,
            'opponent_user_id' => $this->opponent_user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
