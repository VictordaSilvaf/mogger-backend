<?php

declare(strict_types=1);

namespace App\Http\Auth;

use App\Domain\Auth\Actions\LoginUser;
use App\Http\Requests\LoginUserRequest;
use App\Http\Resources\AuthSessionResource;
use Illuminate\Http\JsonResponse;

final class Login
{
    public function __invoke(LoginUserRequest $request, LoginUser $loginUser): JsonResponse
    {
        ['user' => $user, 'token' => $token] = $loginUser(
            $request->string('email')->toString(),
            $request->string('password')->toString(),
        );

        return (new AuthSessionResource($user, $token))->response();
    }
}
