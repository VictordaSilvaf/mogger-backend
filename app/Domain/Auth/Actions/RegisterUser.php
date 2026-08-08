<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Auth\Events\UserRegistered;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class RegisterUser
{
    /**
     * @param  array{name: string, email: string, password: string}  $data
     * @return array{user: User, token: string}
     */
    public function __invoke(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $token = $user->createToken('mobile')->plainTextToken;

            UserRegistered::dispatch($user);

            return [
                'user' => $user,
                'token' => $token,
            ];
        });
    }
}
