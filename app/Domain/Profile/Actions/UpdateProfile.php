<?php

declare(strict_types=1);

namespace App\Domain\Profile\Actions;

use App\Domain\Profile\Events\ProfileUpdated;
use App\Models\Profile;

final class UpdateProfile
{
    public function __construct(private EnsureUsernameIsAvailable $ensureUsernameIsAvailable) {}

    /**
     * @param  array{
     *     username?: string,
     *     display_name?: string|null,
     *     bio?: string|null,
     *     default_visibility?: string,
     *     is_public_profile?: bool
     * }  $data
     */
    public function __invoke(Profile $profile, array $data): Profile
    {
        if (array_key_exists('username', $data)) {
            ($this->ensureUsernameIsAvailable)($data['username'], $profile->id);
            $data['username_normalized'] = mb_strtolower($data['username']);
        }

        $profile->update($data);

        ProfileUpdated::dispatch($profile);

        return $profile->refresh();
    }
}
