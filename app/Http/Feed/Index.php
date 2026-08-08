<?php

declare(strict_types=1);

namespace App\Http\Feed;

use App\Domain\Feed\Actions\BuildFeed;
use App\Http\Requests\IndexFeedRequest;
use App\Http\Resources\FeedPostResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class Index
{
    public function __invoke(IndexFeedRequest $request, BuildFeed $buildFeed): AnonymousResourceCollection
    {
        /** @var User $viewer */
        $viewer = $request->user();

        $feed = $buildFeed(
            $viewer,
            $request->string('mode', 'all')->toString(),
            $request->integer('limit', 20),
        );

        foreach ($feed['posts']->items() as $post) {
            $post->setAttribute('liked_by_me', in_array($post->id, $feed['liked_ids'], true));
        }

        return FeedPostResource::collection($feed['posts']);
    }
}
