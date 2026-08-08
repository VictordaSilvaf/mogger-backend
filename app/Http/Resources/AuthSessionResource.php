<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
final class AuthSessionResource extends JsonResource
{
    public function __construct(User $user, private readonly string $token)
    {
        parent::__construct($user);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'token' => $this->token,
            'user' => UserResource::make($this->resource),
            'profile' => $this->profile === null ? null : ProfileResource::make($this->profile),
        ];
    }
}
