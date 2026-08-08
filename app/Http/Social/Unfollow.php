<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\UnfollowUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class Unfollow
{
    public function __invoke(Request $request, User $user, UnfollowUser $unfollowUser): Response
    {
        /** @var User $follower */
        $follower = $request->user();

        $unfollowUser($follower, $user);

        return response()->noContent();
    }
}
