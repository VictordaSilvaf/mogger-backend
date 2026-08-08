<?php

declare(strict_types=1);

namespace App\Http\Auth;

use App\Domain\Auth\Actions\LogoutUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class Logout
{
    public function __invoke(Request $request, LogoutUser $logoutUser): Response
    {
        /** @var User $user */
        $user = $request->user();

        $logoutUser($user);

        return response()->noContent();
    }
}
