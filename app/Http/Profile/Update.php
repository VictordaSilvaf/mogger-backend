<?php

declare(strict_types=1);

namespace App\Http\Profile;

use App\Domain\Profile\Actions\UpdateProfile;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Models\User;

final class Update
{
    public function __invoke(UpdateProfileRequest $request, UpdateProfile $updateProfile): ProfileResource
    {
        /** @var User $user */
        $user = $request->user();
        $profile = $user->profile;

        abort_unless($profile !== null, 404);

        /** @var array{username?: string, display_name?: string|null, bio?: string|null, default_visibility?: string, is_public_profile?: bool} $data */
        $data = $request->validated();

        return ProfileResource::make($updateProfile($profile, $data));
    }
}
