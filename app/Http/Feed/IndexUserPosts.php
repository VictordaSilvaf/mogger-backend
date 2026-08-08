<?php

declare(strict_types=1);

namespace App\Http\Feed;

use App\Domain\Feed\Actions\ListUserPosts;
use App\Http\Requests\IndexUserPostsRequest;
use App\Http\Resources\FeedPostResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class IndexUserPosts
{
    public function __invoke(IndexUserPostsRequest $request, User $user, ListUserPosts $listUserPosts): AnonymousResourceCollection
    {
        /** @var User $viewer */
        $viewer = $request->user();

        return FeedPostResource::collection(
            $listUserPosts($viewer, $user, $request->integer('limit', 20)),
        );
    }
}
