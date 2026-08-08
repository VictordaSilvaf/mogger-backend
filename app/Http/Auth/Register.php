<?php

declare(strict_types=1);

namespace App\Http\Auth;

use App\Domain\Auth\Actions\RegisterUser;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\AuthSessionResource;
use Illuminate\Http\JsonResponse;

final class Register
{
    public function __invoke(RegisterUserRequest $request, RegisterUser $registerUser): JsonResponse
    {
        /** @var array{name: string, email: string, password: string} $data */
        $data = $request->safe()->only(['name', 'email', 'password']);

        ['user' => $user, 'token' => $token] = $registerUser($data);

        return (new AuthSessionResource($user->load('profile'), $token))
            ->response()
            ->setStatusCode(201);
    }
}
