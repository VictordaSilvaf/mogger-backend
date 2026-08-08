<?php

declare(strict_types=1);

namespace App\Http\Profile;

use App\Domain\Profile\Actions\CreateProfile;
use App\Http\Requests\StoreProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

final class Store
{
    public function __invoke(StoreProfileRequest $request, CreateProfile $createProfile): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        /** @var array{username: string, display_name?: string|null, bio?: string|null, default_visibility?: string, is_public_profile?: bool} $data */
        $data = $request->validated();

        return ProfileResource::make($createProfile($user, $data))
            ->response()
            ->setStatusCode(201);
    }
}
