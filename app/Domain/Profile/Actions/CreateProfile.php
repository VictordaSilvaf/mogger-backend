<?php

declare(strict_types=1);

namespace App\Domain\Profile\Actions;

use App\Domain\Profile\Events\ProfileCreated;
use App\Enums\AuraTier;
use App\Enums\ProfileVisibility;
use App\Enums\SubscriptionTier;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;

final class CreateProfile
{
    public function __construct(private EnsureUsernameIsAvailable $ensureUsernameIsAvailable) {}

    /**
     * @param  array{
     *     username: string,
     *     display_name?: string|null,
     *     bio?: string|null,
     *     default_visibility?: string,
     *     is_public_profile?: bool
     * }  $data
     */
    public function __invoke(User $user, array $data): Profile
    {
        if ($user->profile !== null) {
            throw new HttpResponseException(response()->json([
                'message' => 'Profile already exists.',
                'code' => 'PROFILE_EXISTS',
            ], 409));
        }

        ($this->ensureUsernameIsAvailable)($data['username']);

        return DB::transaction(function () use ($user, $data): Profile {
            $profile = $user->profile()->create([
                'username' => $data['username'],
                'username_normalized' => mb_strtolower($data['username']),
                'display_name' => $data['display_name'] ?? $data['username'],
                'bio' => $data['bio'] ?? null,
                'default_visibility' => $data['default_visibility'] ?? ProfileVisibility::Public->value,
                'is_public_profile' => $data['is_public_profile'] ?? true,
                'xp' => 0,
                'level' => 1,
                'aura_tier' => AuraTier::Comum,
                'subscription_tier' => SubscriptionTier::Free,
            ]);

            ProfileCreated::dispatch($profile);

            return $profile;
        });
    }
}
