<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Domain\Social\Events\UserFollowed;
use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;

final class FollowUser
{
    public function __construct(private ViewerIsBlocked $viewerIsBlocked) {}

    public function __invoke(User $follower, User $target): Follow
    {
        if ($follower->id === $target->id) {
            throw new HttpResponseException(response()->json([
                'message' => 'You cannot follow yourself.',
                'code' => 'cannot_follow_self',
            ], 422));
        }

        abort_if(($this->viewerIsBlocked)($follower, $target->id), 404);

        $follow = Follow::query()->firstOrCreate([
            'follower_id' => $follower->id,
            'following_id' => $target->id,
        ]);

        if ($follow->wasRecentlyCreated) {
            UserFollowed::dispatch($follower, $target);
        }

        return $follow;
    }
}
