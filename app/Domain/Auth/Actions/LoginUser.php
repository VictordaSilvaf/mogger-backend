<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Auth\Events\UserLoggedIn;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class LoginUser
{
    /**
     * @return array{user: User, token: string}
     */
    public function __invoke(string $email, string $password): array
    {
        $user = User::query()->where('email', $email)->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        $token = $user->createToken('mobile')->plainTextToken;

        UserLoggedIn::dispatch($user->load('profile'));

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
