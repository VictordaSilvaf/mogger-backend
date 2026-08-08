<?php

declare(strict_types=1);

namespace App\Http\Auth;

use App\Http\Resources\MeResource;
use App\Models\User;
use Illuminate\Http\Request;

final class Me
{
    public function __invoke(Request $request): MeResource
    {
        /** @var User $user */
        $user = $request->user();

        return MeResource::make($user->load('profile'));
    }
}
