<?php

declare(strict_types=1);

namespace App\Domain\Profile\Actions;

use App\Models\Profile;
use Illuminate\Http\Exceptions\HttpResponseException;

final class EnsureUsernameIsAvailable
{
    public function __invoke(string $username, ?string $ignoreProfileId = null): void
    {
        $taken = Profile::query()
            ->where('username_normalized', mb_strtolower($username))
            ->when($ignoreProfileId !== null, fn ($query) => $query->whereKeyNot($ignoreProfileId))
            ->exists();

        if ($taken) {
            throw new HttpResponseException(response()->json([
                'message' => 'The username has already been taken.',
                'code' => 'USERNAME_TAKEN',
                'errors' => [
                    'username' => ['The username has already been taken.'],
                ],
            ], 409));
        }
    }
}
